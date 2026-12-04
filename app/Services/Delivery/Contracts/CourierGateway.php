<?php

namespace App\Services\Delivery\Contracts;

use App\Models\CourierShipment;

interface CourierGateway
{
    /**
     * Send a booking request to the selected courier.
     *
     * The adapter must use the supplied key for provider-side
     * idempotency if the courier API supports it.
     */
    public function book(
        CourierShipment $shipment,
        string $idempotencyKey,
    ): array;

    /**
     * Look up an existing booking after an uncertain response.
     */
    public function findBooking(
        CourierShipment $shipment,
    ): ?array;
}