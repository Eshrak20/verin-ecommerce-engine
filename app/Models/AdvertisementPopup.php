<?php

namespace App\Models;

use App\Models\Concerns\HidesTimestamps;
use App\Traits\HasImageUrls;
use Database\Factories\AdvertisementPopupFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvertisementPopup extends Model
{
    /** @use HasFactory<AdvertisementPopupFactory> */
    use HasFactory;

    use HasImageUrls;
    use HidesTimestamps;

    protected array $imageFields = ['image'];

    protected $fillable = [
        'title',
        'image',
        'url',
        'start_delay',
        'stay_delay',
        'is_active',
    ];

    protected $casts = [
        'start_delay' => 'integer',
        'stay_delay' => 'integer',
        'is_active' => 'boolean',
    ];
}
