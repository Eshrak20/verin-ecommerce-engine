<?php

namespace App\Queries\Product;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductPriceFilter
{
    public function apply(
        Builder $query,
        Request $request
    ): Builder {
        $min = $request->input('min_price');
        $max = $request->input('max_price');

        // No price filtering requested
        if ($min === null && $max === null) {
            return $query;
        }

        return $query->whereHas(
            'variants',
            function (Builder $variantQuery) use ($min, $max) {
                $variantQuery->where('status', true);

                // Use sale price when available; otherwise use regular price
                $effectivePrice = 'COALESCE(sale_price, price)';

                if ($min !== null) {
                    $variantQuery->whereRaw(
                        "{$effectivePrice} >= ?",
                        [$min]
                    );
                }

                if ($max !== null) {
                    $variantQuery->whereRaw(
                        "{$effectivePrice} <= ?",
                        [$max]
                    );
                }
            }
        );
    }
}
