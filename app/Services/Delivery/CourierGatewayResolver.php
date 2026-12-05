<?php

namespace App\Services\Delivery;

use App\Models\CourierProvider;
use App\Services\Delivery\Contracts\CourierGateway;
use RuntimeException;

class CourierGatewayResolver
{
    public function resolve(CourierProvider $provider): CourierGateway
    {
        if (! $provider->is_enabled) {
            throw new RuntimeException(
                "Courier provider [{$provider->code}] is disabled."
            );
        }

        $providerCode = strtolower(trim($provider->code));
        $providerCode = match ($providerCode) {
            'st' => 'steadfast',
            default => $providerCode,
        };

        $driverClass = config("integrations.couriers.{$providerCode}");

        if (! is_string($driverClass) || ! class_exists($driverClass)) {
            throw new RuntimeException(
                "No valid driver configured for courier [{$provider->code}]."
            );
        }

        $driver = app($driverClass);

        if (! $driver instanceof CourierGateway) {
            throw new RuntimeException(
                "Courier driver [{$driverClass}] must implement CourierGateway."
            );
        }

        return $driver;
    }
}
