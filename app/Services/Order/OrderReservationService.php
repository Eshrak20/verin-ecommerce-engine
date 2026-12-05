<?php

namespace App\Services\Order;

use App\Enums\InventoryReservationStatus;
use App\Models\Inventory;
use App\Models\InventoryReservation;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderReservationService
{
    /**
     * Release all active reservations for an order.
     *
     * Safe to call repeatedly: only RESERVED reservations are released.
     *
     * Locking order:
     * Reservations -> Inventory.
     *
     * The caller should lock the Order first.
     */
    public function releaseForOrder(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $reservations = InventoryReservation::query()
                ->where('order_id', $order->id)
                ->where('status', InventoryReservationStatus::RESERVED->value)
                ->orderBy('variant_id')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($reservations->isEmpty()) {
                return;
            }

            // Aggregate quantities by variant to avoid locking the same
            // inventory row multiple times.
            $quantitiesByVariant = [];

            foreach ($reservations as $reservation) {
                $variantId = (int) $reservation->variant_id;

                $quantitiesByVariant[$variantId] =
                    ($quantitiesByVariant[$variantId] ?? 0)
                    + $this->toMilliUnits($reservation->quantity);
            }

            $variantIds = array_keys($quantitiesByVariant);

            // Always lock inventory rows in a consistent order.
            $inventories = Inventory::query()
                ->whereIn('variant_id', $variantIds)
                ->orderBy('variant_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('variant_id');

            foreach ($quantitiesByVariant as $variantId => $reservedQuantity) {
                $inventory = $inventories->get($variantId);

                if (! $inventory) {
                    throw new RuntimeException(
                        "Inventory is missing for variant {$variantId}."
                    );
                }

                $currentReserved = $this->toMilliUnits($inventory->reserved);

                if ($currentReserved < $reservedQuantity) {
                    throw new RuntimeException(
                        "Reserved inventory is inconsistent for variant {$variantId}."
                    );
                }

                $inventory->reserved = $this->fromMilliUnits(
                    $currentReserved - $reservedQuantity
                );

                $inventory->save();
            }

            // Only mark reservations released after inventory validation
            // and updates have succeeded.
            foreach ($reservations as $reservation) {
                $reservation->status = InventoryReservationStatus::RELEASED;
                $reservation->save();
            }
        }, 3);
    }

    /**
     * Fulfill reservations for a paid order. The caller holds the order lock
     * and runs this inside the payment transaction.
     */
    public function fulfillForOrder(Order $order): ?string
    {
        $reservations = InventoryReservation::query()
            ->where('order_id', $order->id)
            ->orderBy('variant_id')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($reservations->isEmpty()) {
            return 'No inventory reservations were found for this order.';
        }

        $requiredQuantities = [];

        foreach ($reservations as $reservation) {
            if ($reservation->status !== InventoryReservationStatus::RESERVED) {
                return "Reservation {$reservation->id} is no longer active.";
            }

            if ($reservation->expires_at?->isPast()) {
                return "Reservation {$reservation->id} has expired.";
            }

            $variantId = (int) $reservation->variant_id;
            $requiredQuantities[$variantId] = ($requiredQuantities[$variantId] ?? 0)
                + $this->toMilliUnits($reservation->quantity);
        }

        $inventories = Inventory::query()
            ->whereIn('variant_id', array_keys($requiredQuantities))
            ->orderBy('variant_id')
            ->lockForUpdate()
            ->get()
            ->keyBy('variant_id');

        foreach ($requiredQuantities as $variantId => $quantity) {
            $inventory = $inventories->get($variantId);

            if (! $inventory) {
                return "Inventory is missing for variant {$variantId}.";
            }

            if ($this->toMilliUnits($inventory->reserved) < $quantity) {
                return "Reserved stock is insufficient for variant {$variantId}.";
            }

            if ($this->toMilliUnits($inventory->on_hand) < $quantity) {
                return "On-hand stock is insufficient for variant {$variantId}.";
            }
        }

        foreach ($requiredQuantities as $variantId => $quantity) {
            $inventory = $inventories->get($variantId);
            $inventory->on_hand = $this->fromMilliUnits($this->toMilliUnits($inventory->on_hand) - $quantity);
            $inventory->reserved = $this->fromMilliUnits($this->toMilliUnits($inventory->reserved) - $quantity);
            $inventory->save();
        }

        foreach ($reservations as $reservation) {
            $reservation->status = InventoryReservationStatus::FULFILLED;
            $reservation->save();
        }

        return null;
    }

    /**
     * Convert a decimal quantity to integer milliunits.
     *
     * Example: 12.345 becomes 12345.
     */
    private function toMilliUnits(string|int|float $quantity): int
    {
        $value = trim((string) $quantity);

        if (! preg_match('/^\d+(?:\.\d{1,3})?$/', $value)) {
            throw new RuntimeException(
                "Invalid inventory quantity: {$value}."
            );
        }

        [$whole, $fraction] = array_pad(explode('.', $value, 2), 2, '');

        return ((int) $whole * 1000)
            + (int) str_pad($fraction, 3, '0');
    }

    /**
     * Convert integer milliunits back to a decimal quantity.
     */
    private function fromMilliUnits(int $quantity): string
    {
        return intdiv($quantity, 1000)
            .'.'
            .str_pad((string) ($quantity % 1000), 3, '0', STR_PAD_LEFT);
    }
}
