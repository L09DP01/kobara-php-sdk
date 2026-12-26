<?php
require __DIR__ . '/../src/Http/HttpClient.php';
require __DIR__ . '/../src/Resources/Payments.php';
require __DIR__ . '/../src/Exceptions/KobaraException.php';
require __DIR__ . '/../src/Exceptions/KobaraAPIException.php';

class FixtureHttp extends \Kobara\Http\HttpClient {
    public array $calls = [];
    public function request(string $method, string $endpoint, array $data = [], array $headers = []): array {
        $this->calls[] = [$method, $endpoint, $data, $headers];
        return ['data' => ['id' => 'fixture', 'checkout_url' => 'https://pay.kobara.app/checkout/fixture']];
    }
}
function check(bool $condition): void {
    if (!$condition) throw new RuntimeException('SDK contract assertion failed');
}
$http = new FixtureHttp('fixture', 'https://api.kobara.app/v1');
$payments = new \Kobara\Resources\Payments($http);
foreach (['moncash', 'natcash', 'paypal', 'card', 'kobara'] as $provider) {
    $result = $payments->create(['amount' => 1300, 'provider' => $provider], 'fixture-' . $provider);
    $call = end($http->calls);
    check($call[1] === '/payments' && $call[2]['provider'] === $provider && $call[3]['Idempotency-Key'] === 'fixture-' . $provider);
    check($result['data']['checkout_url'] === 'https://pay.kobara.app/checkout/fixture');
}
$payments->get('fixture/id');
check(end($http->calls)[1] === '/payments/fixture%2Fid');
$payments->createSession(['payment_id' => 'fixture', 'payment_methods' => ['card']]);
check(end($http->calls)[1] === '/checkout/sessions');
$error = new \Kobara\Exceptions\KobaraAPIException('Unavailable', 503, 'api_error', 'PAYPAL_UNAVAILABLE', 'fixture');
check($error->getStatusCode() === 503 && $error->getApiCode() === 'PAYPAL_UNAVAILABLE' && $error->getPaymentId() === 'fixture');
echo "PHP SDK payment contracts passed\n";
