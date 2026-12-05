<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FraudProvider extends Model
{
    protected $fillable = [
        'name', 'code', 'is_enabled', 'is_available', 'credentials', 'settings',
        'connection_status', 'last_checked_at', 'last_error',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'is_available' => 'boolean',
            'credentials' => 'encrypted:array',
            'settings' => 'array',
            'last_checked_at' => 'datetime',
        ];
    }
}
