<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\BannerService;
use App\Services\CategoryService;
use App\Services\Product\BestSaleService;
use App\Services\Product\ProductService;
use App\Services\Product\RecentlyViewedService;
use App\Services\Product\RecommendationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct(
        private readonly BannerService $bannerService,
        private readonly CategoryService $categoryService,
        private readonly ProductService $productService,
        private readonly BestSaleService $bestSaleService,
        private readonly RecommendationService $recommendationService,
        private readonly RecentlyViewedService $recentlyViewedService,
    ) {}

    public function index(Request $request)
    {
        $user = Auth::guard('sanctum')->user() ?? $request->user() ?? auth()->user();
        $visitorId = $request->header('X-Visitor-ID');

        $data = [
            'banners' => $this->bannerService->getActiveBanners(),

            'categories' => $this->categoryService->getFeaturedCategories(),

            'flash_sale' => $this->productService->getFlashSale(),

            'featured_products' => $this->productService->getFeaturedProducts(),

            'new_arrivals' => $this->productService->getNewArrivals(),

            'recently_viewed' => $this->recentlyViewedService->getProducts($user, $visitorId),

            'recommendations' => $this->recommendationService->getProducts($user, $visitorId),

            'best_sale' => $this->bestSaleService->getProducts(),
        ];

        return $this->response(
            true,
            'Home data retrieved successfully.',
            200,
            $data
        );
    }

    public function navbar(): JsonResponse
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->select('id', 'name')
            ->with([
                'subCategories' => function ($query) {
                    $query
                        ->where('is_active', true)
                        ->select('id', 'category_id', 'name')
                        ->with([
                            'brands' => function ($query) {
                                $query
                                    ->where('is_active', true)
                                    ->select('id', 'sub_category_id', 'name');
                            },
                        ]);
                },
            ])
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'sub_categories' => $category->subCategories->map(function ($subCategory) {
                        return [
                            'id' => $subCategory->id,
                            'name' => $subCategory->name,
                            'brands' => $subCategory->brands->map(function ($brand) {
                                return [
                                    'id' => $brand->id,
                                    'name' => $brand->name,
                                ];
                            })->values(),
                        ];
                    })->values(),
                ];
            })->values();

        return $this->response(
            true,
            'Navbar data retrieved successfully.',
            200,
            $categories,
        );
    }
}
