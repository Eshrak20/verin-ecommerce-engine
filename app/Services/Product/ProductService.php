<?php

namespace App\Services\Product;

use App\Helpers\ProductFormatter;
use App\Models\FlashSale;
use App\Models\Product;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ProductService
{
    public function __construct(
        private readonly ProductReviewService $reviewService,
        private readonly ProductFormatter $formatter,
        private readonly StockService $stockService,
    ) {}

    public function getFeaturedProducts(): Collection
    {
        return $this->getProducts(
            fn (Builder $query) => $query
                ->where('is_featured', true)
                ->orderByDesc('id'),
        );
    }

    public function getNewArrivals(): Collection
    {
        return $this->getProducts(
            fn (Builder $query) => $query->latest(),
        );
    }

    /**
     * Get active products in the supplied order.
     *
     * @param  array<int, int>  $productIds
     */
    public function getProductsByIds(array $productIds, int $limit = 8): Collection
    {
        $productIds = array_values(array_unique(array_map('intval', $productIds)));

        if ($productIds === []) {
            return collect();
        }

        $products = $this->getProducts(
            fn (Builder $query) => $query->whereIn('products.id', $productIds),
            limit: count($productIds),
        )->keyBy('id');

        return collect($productIds)
            ->map(fn (int $productId) => $products->get($productId))
            ->filter()
            ->take($limit)
            ->values();
    }

    public function getRandomProducts(int $limit = 8): Collection
    {
        return $this->getProducts(
            fn (Builder $query) => $query->inRandomOrder(),
            limit: $limit,
        );
    }

    /**
     * Get the current flash sale information and its products.
     */
    public function getBestSale(): Collection
    {
        return app(BestSaleService::class)->getProducts();
    }

    public function getFlashSale(): array
    {
        $now = now();

        // Retrieve the current active flash sale.
        $flashSale = FlashSale::query()
            ->where('is_active', true)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>', $now)
            ->whereHas('variants', function (Builder $variantQuery) {
                $variantQuery
                    ->where('status', true)
                    ->whereHas('product', function (Builder $productQuery) {
                        $productQuery->where('is_active', true);
                    });
            })
            ->orderByDesc('id')
            ->first();

        // No active flash sale.
        if (! $flashSale) {
            return [
                'flash_sale' => null,
                'products' => [],
            ];
        }

        // Keep the original product retrieval logic.
        $products = $this->getProducts(
            fn (Builder $query) => $query
                ->whereHas('variants', function (Builder $variantQuery) use ($now) {
                    $variantQuery
                        ->where('status', true)
                        ->whereHas('flashSales', function (Builder $saleQuery) use ($now) {
                            $saleQuery
                                ->where('is_active', true)
                                ->where('starts_at', '<=', $now)
                                ->where('ends_at', '>', $now);
                        });
                })
                ->orderByDesc('id'),
            flashSaleOnly: true,
        );

        return [
            'flash_sale' => [
                'name' => $flashSale->name,
                'description' => $flashSale->description,
            ],
            'products' => $products,
        ];
    }

    /**
     * Get paginated wishlist products with available stock.
     */
    public function getWishlistProducts(
        User $user,
        int $perPage = 15,
    ): LengthAwarePaginator {
        $now = now();

        $products = $user->wishlistProducts()
            ->where('products.is_active', true)
            ->with([
                'category:id,name',
                'subCategory:id,name',
                'brand:id,name',

                'deliveryCharge:id,name,inside_dhaka_charge,outside_dhaka_charge,is_active',

                'variants' => function ($query) use ($now) {
                    $query
                        ->where('status', true)
                        ->select([
                            'id',
                            'product_id',
                            'product_color_gallery_id',
                            'unit_id',
                            'sku',
                            'price',
                            'sale_price',
                            'minimum_sale_quantity',
                            'sale_quantity_increment',
                            'low_stock_threshold',
                            'images',
                            'status',
                        ])
                        ->with([
                            'productColorGallery',
                            'unit:id,name,code,symbol',
                            'attributeValues.attribute',
                            'flashSales' => function ($saleQuery) use ($now) {
                                $saleQuery
                                    ->where('is_active', true)
                                    ->where('starts_at', '<=', $now)
                                    ->where('ends_at', '>', $now);
                            },
                        ])
                        ->orderBy('id');
                },
            ])
            ->orderByPivot('id', 'desc')
            ->paginate($perPage);

        $productModels = $products->getCollection();

        // Calculate rating summaries for all wishlist products in one query.
        $ratingSummaries = $this->reviewService
            ->ratingSummaries($productModels);

        $formattedProducts = $productModels
            ->map(function (Product $product) use ($ratingSummaries) {
                $formatted = $this->formatter
                    ->formatProductCard($product);

                if (! $formatted) {
                    return null;
                }

                $rating = $ratingSummaries[$product->id] ?? [
                    'total_review' => 0,
                    'avg_rating' => 0.0,
                ];

                return array_merge($formatted, $rating);
            })
            ->filter()
            ->values();

        $products->setCollection(
            $formattedProducts
        );

        return $products;
    }

    private function getProducts(
        ?callable $queryModifier = null,
        int $limit = 8,
        bool $flashSaleOnly = false,
    ): Collection {
        $now = now();

        $query = Product::query()
            ->where('is_active', true)
            ->with([
                'category',
                'subCategory',
                'brand',

                'deliveryCharge:id,name,inside_dhaka_charge,outside_dhaka_charge,is_active',

                'variants' => function ($query) use ($now) {
                    $query
                        ->where('status', true)
                        ->select([
                            'id',
                            'product_id',
                            'product_color_gallery_id',
                            'unit_id',
                            'sku',
                            'price',
                            'sale_price',
                            'minimum_sale_quantity',
                            'sale_quantity_increment',
                            'low_stock_threshold',
                            'images',
                            'status',
                        ])
                        ->with([
                            'productColorGallery',
                            'unit:id,name,code,symbol',
                            'attributeValues.attribute',
                            'flashSales' => function ($saleQuery) use ($now) {
                                $saleQuery
                                    ->where('is_active', true)
                                    ->where('starts_at', '<=', $now)
                                    ->where('ends_at', '>', $now);
                            },
                        ])
                        ->orderBy('id');
                },
            ]);

        if ($queryModifier !== null) {
            $queryModifier($query);
        }

        $products = $query
            ->limit($limit)
            ->get();

        // Fetch all product ratings in one query.
        $ratingSummaries = $this->reviewService
            ->ratingSummaries($products);

        return $products
            ->map(function (Product $product) use (
                $flashSaleOnly,
                $ratingSummaries,
            ) {
                $formatted = $this->formatter
                    ->formatProductCard($product, $flashSaleOnly);

                if (! $formatted) {
                    return null;
                }

                $rating = $ratingSummaries[$product->id] ?? [
                    'total_review' => 0,
                    'avg_rating' => 0.0,
                ];

                return array_merge($formatted, $rating);
            })
            ->filter()
            ->values();
    }
}
