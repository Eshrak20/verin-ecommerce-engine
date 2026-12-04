<?php

namespace App\Models;

use App\Traits\DeletesCloudinaryMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductColorGallery extends Model
{
    use DeletesCloudinaryMedia;

    protected array $imageFields = ['images'];

    protected $fillable = [
        'product_id',
        'attribute_value_id',
        'images',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $gallery): void {
            $value = AttributeValue::with('attribute')
                ->find($gallery->attribute_value_id);

            if (
                ! $value ||
                strtolower($value->attribute?->name ?? '') !== 'color'
            ) {
                throw ValidationException::withMessages([
                    'attribute_value_id' => 'Choose an attribute value belonging to the Color attribute.',
                ]);
            }
        });

        static::saved(function (self $gallery): void {
            DB::transaction(function () use ($gallery): void {
                Variant::query()
                    ->where('product_id', $gallery->product_id)
                    ->whereHas('attributeValues', fn ($query) => $query->where(
                        'attribute_values.id',
                        $gallery->attribute_value_id
                    )
                    )
                    ->update([
                        'product_color_gallery_id' => $gallery->id,
                    ]);
            });
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function attributeValue(): BelongsTo
    {
        return $this->belongsTo(AttributeValue::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(
            Variant::class,
            'product_color_gallery_id'
        );
    }
}
