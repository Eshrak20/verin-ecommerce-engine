<?php

namespace App\Models;

use App\Models\Concerns\HidesTimestamps;
use App\Traits\HasImageUrls;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, true $true)
 */
class Banner extends Model
{
    use HasImageUrls;
    use HidesTimestamps;

    protected array $imageFields = [
        'banner_image',
    ];
    protected $fillable = [
        'banner_name',
        'banner_image',
        'is_active',
        'is_slide',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_slide' => 'boolean',
        'sort_order' => 'integer',
    ];
}
