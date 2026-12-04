<?php

namespace App\Services\Order;

use App\Enums\InventoryReservationStatus;
use App\Enums\Order\PaymentMethod;
use App\Models\InventoryReservation;
use App\Models\Order;

class InventoryReservationService
{
    public function reserve(
        Order $order,
        array $preparedItems,
        PaymentMethod $paymentMethod,
    ): void {
        $expiresAt = $paymentMethod === PaymentMethod::SSLCOMMERZ
            ? now()->addMinutes(
                (int) config('commerce.online_payment_reservation_minutes', 15)
            )
            : null;

        foreach ($preparedItems as $item) {
            $inventory = $item['inventory'];
            $variant = $item['variant'];
            $quantity = $item['quantity'];

            $inventory->reserved = (float) $inventory->reserved + $quantity;
            $inventory->save();

            InventoryReservation::query()->create([
                'variant_id' => $variant->id,
                'order_id' => $order->id,
                'quantity' => $quantity,
                'status' => InventoryReservationStatus::RESERVED,
                'expires_at' => $expiresAt,
            ]);
        }
    }
}