<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreProductReviewRequest;
use App\Models\Product;
use App\Services\Product\ProductReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ProductReviewController extends Controller
{
    public function index(
        Request $request,
        string $slug,
        ProductReviewService $service
    ): JsonResponse {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if ($product === null) {
            return $this->response(false, 'Product not found.', 404);
        }

        $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'between:1,100'],
        ]);

        $ratingSummary = $service->ratingSummary($product->id);

        $reviews = $service->getReviews(
            $product,
            $request->integer('per_page', 15)
        );

        return $this->response(
            true,
            'Product reviews retrieved successfully.',
            200,
            [
                'product' => [
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'total_review' => $ratingSummary['total_review'],
                    'total_rating' => $ratingSummary['total_rating'],
                    'avg_rating' => $ratingSummary['avg_rating'],
                    'rating_breakdown' => $ratingSummary['rating_breakdown'],
                ],
                'reviews' => $reviews->getCollection()
                    ->map(fn($review) => $service->formatReview($review))
                    ->all(),
                'pagination' => [
                    'current_page' => $reviews->currentPage(),
                    'last_page' => $reviews->lastPage(),
                    'per_page' => $reviews->perPage(),
                    'total' => $reviews->total(),
                ],
            ]
        );
    }

    public function store(
        StoreProductReviewRequest $request,
        string $slug,
        ProductReviewService $service
    ): JsonResponse {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if ($product === null) {
            return $this->response(false, 'Product not found.', 404);
        }

        try {

            $review = $service->submit(
                $product,
                $request->user(),
                $request->validated()
            );
        } catch (Throwable $exception) {
            report($exception);

            return $this->response(
                false,
                'Unable to submit your review. Please try again.',
                500
            );
        }

        $review->setRelation(
            'user',
            $request->user()->loadMissing('profile:id,user_id,avatar')
        );

        return $this->response(
            true,
            'Your review has been submitted and is awaiting approval.',
            201,
            [
                'product' => [
                    'name' => $product->name,
                    'slug' => $product->slug,
                ],
                'review' => $service->formatReview($review),
                'status' => 'pending',
            ]
        );
    }
}
