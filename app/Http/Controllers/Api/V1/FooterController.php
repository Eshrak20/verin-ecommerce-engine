<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FooterSubcategory;
use Illuminate\Http\JsonResponse;

class FooterController extends Controller
{
    public function index(): JsonResponse
    {
        $footerItems = FooterSubcategory::query()
            ->select('id', 'footer_category_id', 'title', 'slug', 'description')
            ->with('category:id,name,slug')
            ->oldest('footer_category_id')
            ->oldest('id')
            ->get();

        $categories = $footerItems
            ->filter(fn(FooterSubcategory $footerItem): bool => $footerItem->category !== null)
            ->groupBy('footer_category_id')
            ->map(function ($items) {
                $category = $items->first()->category;

                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'items' => $items->map(fn(FooterSubcategory $footerItem): array => $this->formatFooterItem($footerItem))->values(),
                ];
            })
            ->values();

        return $this->response(
            true,
            'Footer data retrieved successfully.',
            200,
            ['categories' => $categories]
        );
    }

    public function show(string $slug): JsonResponse
    {
        $footerItem = FooterSubcategory::query()
            ->select('id', 'footer_category_id', 'title', 'slug', 'description')
            ->with('category:id,name,slug')
            ->where('slug', $slug)
            ->first();

        if ($footerItem === null) {
            return $this->response(
                false,
                'Footer item not found.',
                404
            );
        }

        return $this->response(
            true,
            'Footer item retrieved successfully.',
            200,
            $this->formatFooterItem($footerItem, includeCategory: true)
        );
    }

    private function formatFooterItem(FooterSubcategory $footerItem, bool $includeCategory = false): array
    {
        $data = [
            'id' => $footerItem->id,
            'title' => $footerItem->title,
            'slug' => $footerItem->slug,
            'description' => $footerItem->description,
        ];

        if ($includeCategory && $footerItem->category !== null) {
            $data['category'] = [
                'id' => $footerItem->category->id,
                'name' => $footerItem->category->name,
                'slug' => $footerItem->category->slug,
            ];
        }

        return $data;
    }
}
