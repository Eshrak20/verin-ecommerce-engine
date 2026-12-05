<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LowStockAlert extends Model
{
    protected $fillable = [
        'variant_id',
        'last_notified_available',
        'last_notified_at',
    ];

    protected function casts(): array
    {
        return [
            'last_notified_available' => 'decimal:3',
            'last_notified_at' => 'datetime',
        ];
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variant::class);
    }
}
