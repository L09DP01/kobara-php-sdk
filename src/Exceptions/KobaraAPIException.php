<?php

namespace Kobara\Exceptions;

class KobaraAPIException extends KobaraException {
    protected int $statusCode;
    protected string $errorType;

    public function __construct(string $message, int $statusCode, string $errorType = 'api_error', private ?string $apiCode = null, private ?string $paymentId = null) {
        parent::__construct($message, $statusCode);
        $this->statusCode = $statusCode;
        $this->errorType = $errorType;
    }

    public function getStatusCode(): int {
        return $this->statusCode;
    }

    public function getErrorType(): string {
        return $this->errorType;
    }

    public function getApiCode(): ?string {
        return $this->apiCode;
    }

    public function getPaymentId(): ?string {
        return $this->paymentId;
    }
}
