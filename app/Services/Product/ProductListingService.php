<?php

namespace App\Services\Product;

use App\Queries\Product\ProductQueryBuilder;
use Illuminate\Http\Request;

class ProductListingService
{
    public function __construct(
        protected ProductQueryBuilder $queryBuilder,
        protected ProductFilterService $filterService,
        protected ProductPriceService $priceService
    ) {
    }

    public function getListing(Request $request): array
    {
        $contextQuery = $this->queryBuilder->context($request);

        // Calculate facets from the catalog context.
        $filters = $this->filterService->getDynamicFilters(
            clone $contextQuery
        );

        // Apply actual selections to the product results.
        $productQuery = $this->queryBuilder->results(
            clone $contextQuery,
            $request
        );

        $priceRange = $this->priceService->getPriceRange(
            clone $productQuery
        );

        $products = $productQuery->paginate(
            $request->integer('per_page', 10)
        );

        return [
            'filters' => $filters,
            'price' => $priceRange,
            'products' => $products,
        ];
    }
}
