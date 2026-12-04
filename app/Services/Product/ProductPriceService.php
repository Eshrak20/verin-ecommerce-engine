<?php

namespace App\Services\Product;

use App\Models\Variant;
use Illuminate\Database\Eloquent\Builder;

class ProductPriceService
{
    /**
     * Calculate the full price range for the current
     * category/subcategory, independently of filters.
     */
    public function getPriceRange(Builder $query): array
    {
        // Get product IDs from the category/subcategory query.
        // Remove attribute, price, ordering and pagination constraints
        // while preserving the category/subcategory context.
        $productQuery = (clone $query)
            ->reorder()
            ->reorder()
            ->select('products.id')
            ->distinct();

        $priceQuery = Variant::query()
            ->whereIn('product_id', $productQuery)
            ->where('status', true);

        $effectivePrice = 'COALESCE(sale_price, price)';

        $max = (clone $priceQuery)
            ->selectRaw("MAX({$effectivePrice}) AS max_price")
            ->value('max_price');

        return [
            'min' => 0,
            'max' => $max !== null ? (float) $max : 0,
        ];
    }
}
