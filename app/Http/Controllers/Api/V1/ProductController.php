<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ProductIndexRequest;
use App\Http\Requests\Api\ProductSearchRequest;
use App\Http\Resources\Api\ProductCardResource;
use App\Http\Resources\Api\ProductDetailResource;
use App\Http\Resources\Api\ProductSearchResource;
use App\Models\Product;
use App\Services\Product\ProductDetailsService;
use App\Services\Product\ProductListingService;
use App\Services\Product\ProductSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductListingService $listingService,
        private readonly ProductDetailsService $productDetailsService,
        private readonly ProductSearchService $productSearchService,
    ) {
    }

    public function index(ProductIndexRequest $request): JsonResponse
    {
        $listing = $this->listingService->getListing($request);

        $products = $listing['products'];

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully.',

            'data' => [
                'filters' => $listing['filters'],
                'price' => $listing['price'],

                'products' => ProductCardResource::collection(
                    $products->getCollection()
                )->resolve($request),

                'meta' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                ],
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $product = $this->productDetailsService->getBySlug($slug);

        if ($product === null) {
            return $this->response(
                false,
                'Product not found.',
                404,
                null,
            );
        }

        return $this->response(
            true,
            'Product details retrieved successfully.',
            200,
            $product,
        );
    }

    public function search(ProductSearchRequest $request): JsonResponse
    {
        $products = $this->productSearchService->search(
            keyword: $request->validated('q'),
            perPage: $request->integer('per_page', 100),
        );

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully.',
            'data' => [
                'products' => ProductSearchResource::collection(
                    $products->getCollection()
                )->resolve($request),

                'meta' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                ],
            ],
        ]);
    }
}
