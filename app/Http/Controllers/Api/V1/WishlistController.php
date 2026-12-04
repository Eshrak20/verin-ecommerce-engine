<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Product\ProductService;
use App\Services\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct(
        protected WishlistService $wishlistService,
        private readonly ProductService $productService,
    ) {}

    /**
     * Get the authenticated user's wishlist products.
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'between:1,100'],
        ], [
            'page.integer' => 'The page number must be a whole number.',
            'page.min' => 'The page number must be at least 1.',
            'per_page.integer' => 'The number of products per page must be a whole number.',
            'per_page.between' => 'You can request between 1 and 100 wishlist products per page.',
        ]);

        $products = $this->productService->getWishlistProducts(
            $request->user(),
            (int) $request->input('per_page', 15),
        );

        $message = match (true) {
            $products->total() === 0 => 'Your wishlist is empty.',
            $products->isEmpty() => 'No wishlist products found on this page.',
            default => 'Wishlist retrieved successfully.',
        };

        return $this->response(
            true,
            $message,
            200,
            [
                // Already formatted by ProductFormatter, like featured products.
                'products' => $products->items(),
                'total_wishlist' => $products->total(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                ],
            ],
        );
    }

    /**
     * Get the total number of wishlist products.
     */
    public function count(Request $request): JsonResponse
    {
        $count = $this->wishlistService->count($request->user());

        $message = match ($count) {
            0 => 'Your wishlist is empty.',
            1 => 'You have 1 product in your wishlist.',
            default => "You have {$count} products in your wishlist.",
        };

        return $this->response(true, $message, 200, [
            'total_wishlist' => $count,
        ]);
    }

    /**
     * Check whether a product is in the user's wishlist.
     */
    public function show(Request $request, string $slug): JsonResponse
    {
        $product = $this->wishlistService->findBySlug($slug);

        if (! $product) {
            return $this->response(false, 'Product not found.', 404);
        }

        $isWishlisted = $this->wishlistService->isWishlisted(
            $request->user(),
            $product,
        );

        return $this->response(
            true,
            $isWishlisted
                ? 'Product is in your wishlist.'
                : 'Product is not in your wishlist.',
            200,
            [
                'product_id' => $product->id,
                'slug' => $product->slug,
                'is_wishlisted' => $isWishlisted,
            ],
        );
    }

    /**
     * Add a product to the user's wishlist.
     */
    public function store(Request $request, string $slug): JsonResponse
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (! $product) {
            return $this->response(false, 'Product not found.', 404);
        }

        $user = $request->user();

        $added = $this->wishlistService->add($user, $product);

        return $this->response(
            true,
            $added
                ? 'Product added to your wishlist.'
                : 'Product is already in your wishlist.',
            $added ? 201 : 200,
            [
                'product_id' => $product->id,
                'slug' => $product->slug,
                'is_wishlisted' => true,
                'total_wishlist' => $this->wishlistService->count($user),
            ],
        );
    }

    /**
     * Remove a product from the user's wishlist.
     */
    public function destroy(Request $request, string $slug): JsonResponse
    {
        $product = $this->wishlistService->findBySlug($slug);

        if (! $product) {
            return $this->response(false, 'Product not found.', 404);
        }

        $user = $request->user();

        $removed = $this->wishlistService->remove($user, $product);

        return $this->response(
            true,
            $removed
                ? 'Product removed from your wishlist.'
                : 'Product is not in your wishlist.',
            200,
            [
                'product_id' => $product->id,
                'slug' => $product->slug,
                'is_wishlisted' => false,
                'total_wishlist' => $this->wishlistService->count($user),
            ],
        );
    }

    /**
     * Clear all products from the user's wishlist.
     */
    public function clear(Request $request): JsonResponse
    {
        $user = $request->user();

        $removed = $this->wishlistService->clear($user);

        return $this->response(
            true,
            $removed > 0
                ? 'Your wishlist has been cleared.'
                : 'Your wishlist is already empty.',
            200,
            [
                'removed_count' => $removed,
                'total_wishlist' => $this->wishlistService->count($user),
            ],
        );
    }
}
