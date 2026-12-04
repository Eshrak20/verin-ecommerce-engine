<?php

namespace App\Services\Delivery\Drivers;

use App\Models\CourierShipment;
use App\Services\Delivery\Contracts\CourierGateway;

class SteadfastCourierGateway implements CourierGateway
{
    public function book(
        CourierShipment $shipment,
        string $idempotencyKey,
    ): array {
        // Implement the real Steadfast API request here.
        throw new \LogicException(
            'Steadfast booking integration is not implemented yet.'
        );
    }

    public function findBooking(
        CourierShipment $shipment,
    ): ?array {
        // Implement lookup/reconciliation using the real API.
        throw new \LogicException(
            'Steadfast booking reconciliation is not implemented yet.'
        );
    }
}