<?php

namespace App\Queries\Product;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductStockFilter
{
    public function apply(
        Builder $query,
        Request $request
    ): Builder {
        if (!$request->has('in_stock')) {
            return $query;
        }

        if ($request->boolean('in_stock')) {
            return $query->whereHas(
                'variants',
                fn (Builder $variantQuery) => $variantQuery
                    ->where('status', true)
                    ->where('stock', '>', 0)
            );
        }

        return $query->whereDoesntHave(
            'variants',
            fn (Builder $variantQuery) => $variantQuery
                ->where('status', true)
                ->where('stock', '>', 0)
        );
    }
}
