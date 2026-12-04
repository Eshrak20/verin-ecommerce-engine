<?php

namespace App\Helpers;

use App\Models\StockEntryItem;
use App\Models\Variant;

class PricingHelper
{
    public function getUnitCost(Variant $variant): ?float
    {
        $unitCost = StockEntryItem::query()
            ->where('variant_id', $variant->id)
            ->whereHas('stockEntry', function ($query) {
                $query->where('status', 'posted');
            })
            ->where('unit_cost', '>', 0)
            ->latest('id')
            ->value('unit_cost');

        return $unitCost !== null
            ? (float) $unitCost
            : null;
    }

    public function hasUnitCost(Variant $variant): bool
    {
        return $this->getUnitCost($variant) !== null;
    }

    public function formatPrice(float $price): string
    {
        return '৳' . number_format($price, 2);
    }
}