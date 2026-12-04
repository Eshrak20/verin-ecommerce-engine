<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourierProvider extends Model
{
    protected $fillable = [
        'name',
        'code',
        'is_enabled',
        'is_available',
        'credentials',
        'settings',
        'connection_status',
        'last_checked_at',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'is_available' => 'boolean',

            // Store credentials encrypted at rest.
            'credentials' => 'encrypted:array',

            'settings' => 'array',
            'last_checked_at' => 'datetime',
        ];
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(CourierShipment::class);
    }
}