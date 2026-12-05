<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Models\ProductView;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RecentlyViewedService
{
    public function __construct(private readonly ProductService $productService) {}

    public function record(Product $product, ?User $user, ?string $visitorId): void
    {
        $this->recordProductId($product->id, $user, $visitorId);
    }

    public function recordProductId(int $productId, ?User $user, ?string $visitorId): void
    {
        if ($user === null && blank($visitorId)) {
            return;
        }

        $view = ProductView::query()
            ->where('product_id', $productId)
            ->when($user, fn ($query) => $query->where('user_id', $user->id))
            ->when(! $user, fn ($query) => $query->whereNull('user_id')->where('visitor_id', $visitorId))
            ->first();

        $view ??= new ProductView([
            'product_id' => $productId,
            'user_id' => $user?->id,
            'visitor_id' => $user === null ? $visitorId : null,
        ]);

        $view->viewed_at = now();
        $view->save();
    }

    public function mergeVisitorHistory(User $user, ?string $visitorId): void
    {
        if (blank($visitorId)) {
            return;
        }

        DB::transaction(function () use ($user, $visitorId): void {
            ProductView::query()
                ->whereNull('user_id')
                ->where('visitor_id', $visitorId)
                ->orderBy('viewed_at')
                ->get()
                ->each(function (ProductView $guestView) use ($user): void {
                    $userView = ProductView::query()
                        ->where('user_id', $user->id)
                        ->where('product_id', $guestView->product_id)
                        ->first();

                    if ($userView !== null) {
                        if ($guestView->viewed_at?->isAfter($userView->viewed_at)) {
                            $userView->viewed_at = $guestView->viewed_at;
                            $userView->save();
                        }

                        $guestView->delete();

                        return;
                    }

                    $guestView->user_id = $user->id;
                    $guestView->visitor_id = null;
                    $guestView->save();
                });
        });
    }

    /**
     * @return array<int, int>
     */
    public function productIds(?User $user, ?string $visitorId, int $limit = 20): array
    {
        return ProductView::query()
            ->where(fn ($query) => $user
                ? $query->where('user_id', $user->id)
                : $query->whereNull('user_id')->where('visitor_id', $visitorId))
            ->latest('viewed_at')
            ->pluck('product_id')
            ->unique()
            ->take($limit)
            ->map(fn ($id): int => (int) $id)
            ->values()
            ->all();
    }

    public function getProducts(?User $user, ?string $visitorId, int $limit = 8): Collection
    {
        return $this->productService->getProductsByIds(
            $this->productIds($user, $visitorId, $limit),
            $limit,
        );
    }
}
