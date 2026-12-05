<?php

namespace App\Models;

use App\Services\Notification\PushNotificationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'is_featured',
        'is_active',

        'category_id',
        'subcategory_id',
        'brand_id',

        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Product $product): void {
            DB::afterCommit(fn () => app(PushNotificationService::class)->productCreated($product));
        });

        static::forceDeleting(function (Product $product): bool {
            if ($product->hasTransactionHistory()) {
                return false;
            }

            $product->variants()
                ->withTrashed()
                ->get()
                ->each
                ->forceDelete();

            $product->colorGalleries()
                ->get()
                ->each
                ->forceDelete();

            $product->reviews()
                ->withTrashed()
                ->get()
                ->each
                ->forceDelete();

            return true;
        });

        static::creating(function (Product $product): void {
            if (auth()->check() && blank($product->created_by)) {
                $product->created_by = auth()->id();
            }
        });

        static::updating(function (Product $product): void {
            if (auth()->check()) {
                $product->updated_by = auth()->id();
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(Variant::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function hasTransactionHistory(): bool
    {
        return $this->orderItems()->exists()
            || $this->variants()
                ->withTrashed()
                ->where(fn (Builder $query): Builder => $query->withTransactionHistory())
                ->exists();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function flashSales(): BelongsToMany
    {
        return $this->belongsToMany(
            FlashSale::class,
            'flash_sale_variants',
            'variant_id',
            'flash_sale_id',
            'id',
            'id'
        )->withPivot([
            'sale_price',
            'quantity_limit',
            'sold_quantity',
        ])->withTimestamps();
    }

    public function colorGalleries(): HasMany
    {
        return $this->hasMany(ProductColorGallery::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function deliveryCharge(): BelongsTo
    {
        return $this->belongsTo(DeliveryCharge::class);
    }
}
