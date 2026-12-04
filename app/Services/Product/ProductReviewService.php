<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProductReviewService
{
    public function __construct(private readonly CloudinaryService $cloudinary) {}

    public function submit(
        Product $product,
        User $user,
        array $data
    ): ProductReview {
        $storedFiles = [];

        try {
            // Store uploaded images and collect their paths.
            foreach ($data['files'] ?? [] as $file) {
                $storedFiles[] = $this->cloudinary->store($file, "product-reviews/{$product->id}");
            }

            return DB::transaction(function () use (
                $product,
                $user,
                $data,
                $storedFiles
            ) {
                return ProductReview::query()->create([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'rating' => $data['rating'],
                    'review' => $data['review'],
                    'files' => $storedFiles,
                    'approved_at' => null,
                ]);
            });
        } catch (Throwable $exception) {
            // Remove uploaded images if review creation fails.
            if (! empty($storedFiles)) {
                $this->cloudinary->delete($storedFiles);
            }

            throw $exception;
        }
    }

    public function ratingSummaries(
        Collection $products
    ): array {
        $productIds = $products->modelKeys();

        if (empty($productIds)) {
            return [];
        }

        return ProductReview::query()
            ->whereIn('product_id', $productIds)
            ->whereNotNull('approved_at')
            ->select('product_id')
            ->selectRaw('COUNT(*) as total_review')
            ->selectRaw('COALESCE(ROUND(AVG(rating), 2), 0) as avg_rating')
            ->groupBy('product_id')
            ->get()
            ->mapWithKeys(fn ($review) => [
                $review->product_id => [
                    'total_review' => (int) $review->total_review,
                    'avg_rating' => (float) $review->avg_rating,
                ],
            ])
            ->all(); // এই অংশটি নিশ্চিত করো
    }

    private function resolveProduct(int|string $identifier): Product
    {
        return Product::query()
            ->when(
                is_int($identifier),
                fn ($query) => $query->where('id', $identifier),
                fn ($query) => $query->where('slug', $identifier),
            )
            ->firstOrFail();
    }

    private function publishedReviews(Product $product)
    {
        return ProductReview::query()
            ->where('product_id', $product->id)
            ->whereNotNull('approved_at');
    }

    public function ratingSummary(int|string $identifier): array
    {
        $product = $this->resolveProduct($identifier);

        $ratingCounts = $this->publishedReviews($product)
            ->select('rating')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $totalReviews = (int) $ratingCounts->sum();
        $totalRating = 0;
        $ratingBreakdown = [];

        foreach (range(5, 1) as $rating) {
            $count = (int) $ratingCounts->get($rating, 0);

            $totalRating += $rating * $count;

            $ratingBreakdown[] = [
                'rating' => $rating,
                'count' => $count,
                'percentage' => $totalReviews > 0
                    ? round(($count / $totalReviews) * 100, 2)
                    : 0.0,
            ];
        }

        return [
            'product_id' => $product->id,
            'total_review' => $totalReviews,
            'total_rating' => $totalRating,
            'avg_rating' => $totalReviews > 0
                ? round($totalRating / $totalReviews, 2)
                : 0.0,
            'rating_breakdown' => $ratingBreakdown,
        ];
    }

    public function averageRating(int|string $identifier): float
    {
        return $this->ratingSummary($identifier)['avg_rating'];
    }

    public function totalReviews(int|string $identifier): int
    {
        return $this->ratingSummary($identifier)['total_review'];
    }

    public function totalRating(int|string $identifier): int
    {
        return $this->ratingSummary($identifier)['total_rating'];
    }

    public function getReviews(
        Product $product,
        int $perPage = 15
    ): LengthAwarePaginator {
        return $this->publishedReviews($product)
            ->with(['user:id,name', 'user.profile:id,user_id,avatar'])
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function formatReview(ProductReview $review): array
    {
        $avatar = $review->user?->profile?->avatar;
        $profilePhoto = null;

        if (filled($avatar)) {
            $profilePhoto = str_starts_with($avatar, 'https://')
                || str_starts_with($avatar, 'http://')
                ? $avatar
                : app(CloudinaryService::class)->url($avatar);
        }

        return [
            'id' => $review->id,
            'user_name' => $review->user?->name ?? 'Deleted user',
            'user_profile_photo' => $profilePhoto,
            'rating' => $review->rating,
            'review' => $review->review,
            'files' => array_map(
                fn (string $path): string => app(CloudinaryService::class)->url($path),
                $review->files ?? [],
            ),
            'created_at' => $review->created_at?->toISOString(),
        ];
    }
}
