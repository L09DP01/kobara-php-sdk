# Kobara PHP SDK

SDK serveur officiel pour les paiements Kobara, les retraits MonCash/NatCash et la vérification des webhooks.

```bash
composer require kobara/php-sdk
```

```php
use Kobara\KobaraClient;

$kobara = new KobaraClient($_ENV['KOBARA_SECRET_KEY']);
$payment = $kobara->payments->create([
    'amount' => 2500,
    'currency' => 'HTG',
    'provider' => 'kobara',
    'success_url' => 'https://shop.example/success',
    'cancel_url' => 'https://shop.example/cancel',
], 'payment-1001');

echo $payment['data']['checkout_url'];
```

Les paiements prennent en charge le checkout unifié, MonCash, NatCash, carte, PayPal, Apple Pay et Google Pay selon les activations du compte marchand. Les retraits publics acceptent uniquement `moncash` et `natcash`.

```php
$withdrawal = $kobara->withdrawals->create([
    'amount' => 1000,
    'method' => 'moncash',
    'account_currency' => 'HTG',
    'wallet' => '50934567890',
], 'withdrawal-1001');
```

L'URL par défaut est `https://api.kobara.app/v1`. Le SDK génère une clé d'idempotence si le second argument est omis.

Documentation: https://docs.kobara.app/docs/php-sdk

## Vérification et session carte

Avec les méthodes de la branche source actuelle :

```php
$result = $kobara->payments->get($payment['data']['id']);
// Vérifiez le montant, la devise, l'environnement et le statut côté serveur.
```

Pour un paiement créé avec provider card, appelez :

```php
$session = $kobara->payments->createSession([
    'payment_id' => $payment['data']['id'],
    'origin' => 'https://shop.example',
    'order_reference' => 'ORDER-1001',
    'payment_methods' => ['card'],
]);
```

Utilisez [le SDK navigateur](https://docs.kobara.app/docs/payment-sdk) avec la session. Pour les autres parcours, suivez checkout_url retournée. Une erreur HTTP expose getStatusCode(), getApiCode() et getPaymentId() si disponible. Vérifiez le paiement avant toute nouvelle tentative.

`php tests/payments.php` vérifie le contrat sans paiement réel. Les nouvelles méthodes nécessitent une version du package qui les contient.
