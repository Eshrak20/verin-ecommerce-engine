<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class WishlistService
{
    public function __construct(
        protected StockService $stockService,
    ) {}

    public function index(
        User $user,
        int $perPage = 15,
    ): LengthAwarePaginator {
        $products = $user->wishlistProducts()
            ->with([
                'category:id,name',
                'subCategory:id,name',
                'brand:id,name',
                'variants' => fn ($query) => $query
                    ->where('status', true)
                    ->orderBy('id')
                    ->limit(1),
            ])
            ->orderByPivot('id', 'desc')
            ->paginate($perPage);

        $products->getCollection()->each(function (Product $product) {
            $variant = $product->variants->first();

            $product->setAttribute(
                'available_stock',
                $variant
                    ? $this->stockService->getAvailableStock($variant)
                    : 0,
            );
        });

        return $products;
    }

    public function count(User $user): int
    {
        return $user->wishlistProducts()->count();
    }

    public function findBySlug(string $slug): ?Product
    {
        return Product::query()
            ->where('slug', $slug)
            ->first();
    }

    public function isWishlisted(User $user, Product $product): bool
    {
        return $user->wishlistProducts()
            ->whereKey($product->id)
            ->exists();
    }

    public function add(User $user, Product $product): bool
    {
        return DB::transaction(function () use ($user, $product): bool {
            User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            $changes = $user->wishlistProducts()
                ->syncWithoutDetaching([$product->id]);

            return $changes['attached'] !== [];
        });
    }

    public function remove(User $user, Product $product): bool
    {
        return $user->wishlistProducts()->detach($product->id) > 0;
    }

    public function clear(User $user): int
    {
        return $user->wishlistProducts()->detach();
    }
}