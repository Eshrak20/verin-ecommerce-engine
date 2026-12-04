<?php

namespace App\Models;

use App\Models\Concerns\HidesTimestamps;
use App\Traits\HasImageUrls;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasImageUrls;
    use HidesTimestamps;

    protected $fillable = [
        'name',
        'slug',
        'image',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $imageFields = [
        'image',
    ];

    public function subCategories(): HasMany
    {
        return $this->hasMany(SubCategory::class);
    }

    public function brands(): HasMany
    {
        return $this->hasMany(Brand::class);
    }
}
