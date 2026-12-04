<?php

namespace App\Services\Fraud;

use App\Services\Fraud\Contracts\FraudCheckProvider;
use RuntimeException;

class FraudCheckProviderResolver
{
    public function providerName(): string
    {
        return (string) (
            config('integrations.fraud.provider') ?: 'unconfigured'
        );
    }

    public function resolve(): FraudCheckProvider
    {
        $provider = config('integrations.fraud.provider');

        if (! is_string($provider) || $provider === '') {
            throw new RuntimeException(
                'No fraud-check provider has been selected.'
            );
        }

        $driverClass = config("integrations.fraud.drivers.{$provider}");

        if (! is_string($driverClass) || ! class_exists($driverClass)) {
            throw new RuntimeException(
                "No valid fraud-check driver configured for [{$provider}]."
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