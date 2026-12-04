<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Footer extends Model
{
    protected $fillable = [
        'short_description',
        'copyright_text',
    ];

    public function footerSubcategories(): HasMany
    {
        return $this->hasMany(
            FooterSubcategory::class
        )->orderBy('id');
    }
}