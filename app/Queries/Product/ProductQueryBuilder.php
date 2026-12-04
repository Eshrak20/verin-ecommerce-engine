<?php

namespace App\Queries\Product;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductQueryBuilder
{
    public function __construct(
        protected ProductAttributeFilter $attributeFilter,
        protected ProductPriceFilter $priceFilter,
        protected ProductStockFilter $stockFilter,
        protected ProductSort $sort
    ) {}

    /**
     * Build the category/context query.
     *
     * This query intentionally excludes selected attribute,
     * price and stock filters.
     */
    public function context(Request $request): Builder
    {
        $query = Product::query()
            ->where('is_active', true);

        if ($request->filled('category_id')) {
            $query->where(
                'category_id',
                $request->integer('category_id')
            );
        }

        if ($request->filled('subcategory_id')) {
            $query->where(
                'subcategory_id',
                $request->integer('subcategory_id')
            );
        }

        if ($request->filled('brand_id')) {
            $query->where(
                'brand_id',
                $request->integer('brand_id')
            );
        }

        if ($request->has('is_featured')) {
            $query->where(
                'is_featured',
                $request->boolean('is_featured')
            );
        }

        return $query;
    }

    /**
     * Build the final product results query.
     */
    public function results(
        Builder $context,
        Request $request
    ): Builder {
        $query = clone $context;

        $this->attributeFilter->apply($query, $request);
        $this->priceFilter->apply($query, $request);
        $this->stockFilter->apply($query, $request);

        $query->with([
            'category:id,name',
            'subCategory:id,name',
            'brand:id,name',
            'variants' => fn($variantQuery) => $variantQuery
                ->where('status', true)
                // ->with('images'),
        ]);

        return $this->sort->apply($query, $request);
    }
}
