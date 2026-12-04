<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;


class CategoryService
{
    public function getFeaturedCategories(): Collection
    {
        return Category::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
