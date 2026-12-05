<?php

namespace App\Services\Fraud;

use App\Models\FraudProvider;
use App\Services\Fraud\Contracts\FraudCheckProvider;
use RuntimeException;

class FraudCheckProviderResolver
{
    public function providerName(?FraudProvider $provider = null): string
    {
        return $provider?->code
            ?? (string) (config('integrations.fraud.provider') ?: 'unconfigured');
    }

    public function resolve(FraudProvider $provider): FraudCheckProvider
    {
        $providerCode = strtolower(trim($provider->code));
        $driverClass = config("integrations.fraud.drivers.{$providerCode}");

        if (! is_string($driverClass) || ! class_exists($driverClass)) {
            throw new RuntimeException(
                "No valid fraud-check driver configured for [{$provider->code}]."
            );
        }

        $driver = app($driverClass);

        if (! $driver instanceof FraudCheckProvider) {
            throw new RuntimeException(
                "Fraud driver [{$driverClass}] must implement FraudCheckProvider."
            );
        }

        return $driver;
    }
}
