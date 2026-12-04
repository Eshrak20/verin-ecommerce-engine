<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FlashSale extends Model
{
    protected $fillable = [
        'name',
        'description',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
    
    public function variants(): BelongsToMany
    {
        return $this->belongsToMany(
            Variant::class,
            'flash_sale_variants',
            'flash_sale_id',
            'variant_id'
        )
            ->withPivot([
                'sale_price',
                'quantity_limit',
                'sold_quantity',
            ])
            ->withTimestamps();
    }
}
