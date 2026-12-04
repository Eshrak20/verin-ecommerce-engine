<?php

namespace App\Services\Product;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductSearchService
{
    public function search(
        string $keyword,
        int $perPage = 100
    ): LengthAwarePaginator {
        $keyword = trim($keyword);
        $search = '%' . $keyword . '%';

        return Product::query()
            ->select([
                'id',
                'category_id',
                'subcategory_id',
                'brand_id',
                'name',
                'slug',
            ])
            ->where('is_active', true)

            ->whereHas('variants', function ($query) {
                $query->where('status', true);
            })

            ->where(function ($query) use ($search) {
                $query
                    ->where('name', 'LIKE', $search)
                    ->orWhere('slug', 'LIKE', $search)
                    ->orWhereHas('variants', function ($variantQuery) use ($search) {
                        $variantQuery
                            ->where('status', true)
                            ->where('sku', 'LIKE', $search);
                    });
            })

            ->with([
                'variants' => function ($query) {
                    $query
                        ->select([
                            'id',
                            'product_id',
                            'sku',
                            'images',
                        ])
                        ->where('status', true)
                        ->orderBy('id')
                        ->limit(1);
                },

                'category:id,name,slug',
                'subcategory:id,name,slug',
                'brand:id,name,slug',
            ])

            // Prioritize products starting with the search keyword.
            ->orderByRaw(
                'CASE
                    WHEN name LIKE ? THEN 1
                    WHEN slug LIKE ? THEN 2
                    ELSE 3
                END',
                [
                    $keyword . '%',
                    $keyword . '%',
                ]
            )
            ->orderBy('name')
            ->paginate($perPage);
    }
}