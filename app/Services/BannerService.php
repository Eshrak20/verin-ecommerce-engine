<?php

namespace App\Services;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Collection;

class BannerService
{
    public function getActiveBanners(): Collection
    {
        return Banner::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();
    }
}