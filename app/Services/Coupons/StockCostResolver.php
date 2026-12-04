<?php

namespace App\Services\Coupons;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Resolves the latest posted stock-entry unit cost for a variant.
 *
 * IMPORTANT: adjust stock_entries.status = 'posted' to your real schema.
 * This assumes stock_entry_items has product_variant_id and unit_cost, and
 * stock_entries has id/status. It intentionally does not read cost from variants.
 */
class StockCostResolver
{
    public function forVariant(int $variantId): ?float
    {
        if (! DB::getSchemaBuilder()->hasTable('stock_entry_items')
            || ! DB::getSchemaBuilder()->hasTable('stock_entries')) {
            throw new RuntimeException('Stock entry tables are required to evaluate below-cost coupons.');
        }

        $cost = DB::table('stock_entry_items as sei')
            ->join('stock_entries as se', 'se.id', '=', 'sei.stock_entry_id')
            ->where('sei.product_variant_id', $variantId)
            ->where('se.status', 'posted')
            ->orderByDesc('se.id')
            ->value('sei.unit_cost');

        return $cost === null ? null : (float) $cost;
    }
}
