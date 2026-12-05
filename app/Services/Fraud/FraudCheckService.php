<?php

namespace App\Services\Fraud;

use App\Models\FraudCheck;
use App\Models\Order;
use App\Services\Order\OrderAutomationService;
use RuntimeException;
use Throwable;

class FraudCheckService
{
    public function __construct(
        private FraudCheckProviderResolver $resolver,
        private OrderAutomationService $automation,
    ) {}

    public function check(Order $order): array
    {
        $providers = $this->automation->fraudProvidersForCheck();

        if ($providers === []) {
            throw new RuntimeException('No enabled fraud-check provider is configured.');
        }

        $errors = [];

        foreach ($providers as $provider) {
            try {
                return $this->resolver->resolve($provider)->check($order, $provider) + [
                    'provider' => $provider->code,
                ];
            } catch (Throwable $exception) {
                $errors[] = "{$provider->name}: {$exception->getMessage()}";
            }
        }

        throw new RuntimeException(implode(' | ', $errors));
    }

    public function providerName(): string
    {
        return $this->automation->fraudProvidersForCheck()[0]?->code
            ?? $this->resolver->providerName();
    }

    public function saveUnavailable(
        Order $order,
        string $message,
        ?string $provider = null,
    ): FraudCheck {
        return $order->fraudChecks()->create([
            'provider' => $provider ?? $this->providerName(),
            'status' => 'unavailable',
            'requires_review' => true,
            'error_message' => $message,
            'checked_at' => now(),
        ]);
    }
}
