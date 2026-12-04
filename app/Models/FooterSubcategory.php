<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class FooterSubcategory extends Model
{
    protected $fillable = [
        'footer_category_id',
        'title',
        'slug',
        'description',
    ];

    protected static function booted(): void
    {
        static::saving(function (FooterSubcategory $footerItem): void {
            if (blank($footerItem->slug)) {
                $footerItem->slug = Str::slug($footerItem->title);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            FooterCategory::class,
            'footer_category_id'
        );
    }
}
