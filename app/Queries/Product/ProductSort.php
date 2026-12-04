<?php

namespace App\Queries\Product;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductSort
{
    public function apply(
        Builder $query,
        Request $request
    ): Builder {
        $sortBy = $request->input('sort_by', 'created_at');
        $direction = $request->input('sort_direction', 'desc');

        if ($sortBy === 'price') {
            $query->orderByRaw(
                '(SELECT MIN(COALESCE(v.sale_price, v.price))
                 FROM product_variants AS v
                 WHERE v.product_id = products.id
                 AND v.status = ?) ' . strtoupper($direction),
                [true]
            );

            return $query->orderBy('products.id');
        }

        return $query
            ->orderBy("products.{$sortBy}", $direction)
            ->orderBy('products.id');
    }
}
