<?php

namespace App\Services\Fraud;

use App\Models\FraudCheck;
use App\Models\Order;

class FraudCheckService
{
    public function __construct(
        private FraudCheckProviderResolver $resolver,
    ) {}

    public function check(Order $order): array
    {
        return $this->resolver->resolve()->check($order);
    }

    public function providerName(): string
    {
        return $this->resolver->providerName();
    }

    public function saveUnavailable(
        Order $order,
        string $message,
    ): FraudCheck {
        return $order->fraudChecks()->create([
            'provider' => $this->providerName(),
            'status' => 'unavailable',
            'requires_review' => true,
            'error_message' => $message,
            'checked_at' => now(),
        ]);
    }
}