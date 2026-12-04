<?php

namespace App\Services;

use App\Enums\InventoryReservationStatus;
use App\Models\StockMovement;
use App\Models\Variant;
use Illuminate\Database\Eloquent\Builder;

class StockService
{
    public function getStock(Variant $variant): float
    {
        $in = (float) $variant->stockMovements()
            ->whereIn('type', [
                StockMovement::TYPE_IN,
                StockMovement::TYPE_ADJUSTMENT_IN,
            ])
            ->sum('quantity');

        $out = (float) $variant->stockMovements()
            ->whereIn('type', [
                StockMovement::TYPE_OUT,
                StockMovement::TYPE_ADJUSTMENT_OUT,
            ])
            ->sum('quantity');

        return max(0, round($in - $out, 3));
    }

    public function getReservedStock(Variant $variant): int
    {
        return $variant->inventoryReservations()
            ->where(
                'status',
                InventoryReservationStatus::RESERVED
            )
            ->where(function (Builder $query) {
                $query
                    ->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->sum('quantity');
    }

    public function getAvailableStock(Variant $variant): int
    {
        return max(
            0,
            $this->getStock($variant)
                - $this->getReservedStock($variant)
        );
    }

    public function isLowStock(Variant $variant): bool
    {
        return $this->getAvailableStock($variant)
            <= $variant->low_stock_threshold;
    }
}
