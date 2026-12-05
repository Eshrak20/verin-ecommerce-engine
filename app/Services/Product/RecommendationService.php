<?php

namespace App\Services\Product;

use App\Enums\Order\OrderStatus;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;

class RecommendationService
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly RecentlyViewedService $recentlyViewedService,
    ) {}

    public function getProducts(?User $user, ?string $visitorId, int $limit = 8): Collection
    {
        $recentIds = $this->recentlyViewedService->productIds($user, $visitorId);
        $wishlistIds = $user?->wishlistProducts()->pluck('products.id')->map(fn ($id): int => (int) $id)->all() ?? [];
        $purchasedIds = $user === null ? [] : OrderItem::query()
            ->whereHas('order', fn ($query) => $query
                ->where('user_id', $user->id)
                ->whereNotIn('status', [OrderStatus::CANCELLED, OrderStatus::RETURNED, OrderStatus::REFUNDED]))
            ->whereNotNull('product_id')
            ->pluck('product_id')
            ->unique()
            ->map(fn ($id): int => (int) $id)
            ->all();

        $signalIds = array_values(array_unique([...$recentIds, ...$wishlistIds, ...$purchasedIds]));

        if ($signalIds === []) {
            return $this->productService->getRandomProducts($limit);
        }

        $signals = Product::query()
            ->whereIn('id', $signalIds)
            ->get(['id', 'category_id', 'brand_id']);

        $categoryIds = $signals->pluck('category_id')->filter()->unique()->values();
        $brandIds = $signals->pluck('brand_id')->filter()->unique()->values();

        $candidates = Product::query()
            ->where('is_active', true)
            ->whereNotIn('id', $signalIds)
            ->where(function ($query) use ($categoryIds, $brandIds): void {
                $query->whereIn('category_id', $categoryIds)
                    ->orWhereIn('brand_id', $brandIds)
                    ->orWhere('is_featured', true);
            })
            ->get(['id', 'category_id', 'brand_id', 'is_featured']);

        $scores = $candidates->mapWithKeys(function (Product $product) use ($signals): array {
            $score = 0;

            if (in_array($product->category_id, $signals->pluck('category_id')->all(), true)) {
                $score += 3;
            }

            if (in_array($product->brand_id, $signals->pluck('brand_id')->all(), true)) {
                $score += 3;
            }

            $score += (int) $product->is_featured;

            return [$product->id => $score];
        })->sortDesc();

        $products = $this->productService->getProductsByIds($scores->keys()->take($limit)->all(), $limit);

        return $products->isNotEmpty()
            ? $products
            : $this->productService->getRandomProducts($limit);
    }
}
