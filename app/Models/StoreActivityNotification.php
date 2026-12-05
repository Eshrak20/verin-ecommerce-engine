<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreActivityNotification extends Model
{
    protected $fillable = ['type', 'title', 'body', 'data', 'is_active', 'published_at'];

    protected function casts(): array
    {
        return ['data' => 'array', 'is_active' => 'boolean', 'published_at' => 'datetime'];
    }
}
