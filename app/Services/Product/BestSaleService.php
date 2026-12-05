<?php

namespace App\Services\Product;

use App\Enums\Order\OrderStatus;
use App\Models\OrderItem;
use Illuminate\Support\Collection;

class BestSaleService
{
    public function __construct(private readonly ProductService $productService) {}

    public function getProducts(int $limit = 8): Collection
    {
        $productIds = OrderItem::query()
            ->select('product_id')
            ->selectRaw('SUM(order_items.quantity) as sold_quantity')
            ->whereNotNull('product_id')
            ->whereHas('order', fn ($query) => $query->whereNotIn('status', [
                OrderStatus::CANCELLED,
                OrderStatus::RETURNED,
                OrderStatus::REFUNDED,
            ]))
            ->groupBy('product_id')
            ->orderByDesc('sold_quantity')
            ->limit($limit)
            ->pluck('product_id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        $products = $this->productService->getProductsByIds($productIds, $limit);

        return $products->isNotEmpty()
            ? $products
            : $this->productService->getRandomProducts($limit);
    }
}
