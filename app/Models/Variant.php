<?php

namespace App\Models;

use App\Services\Notification\PushNotificationService;
use App\Traits\HasImageUrls;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Variant extends Model
{
    use HasImageUrls, SoftDeletes;

    protected array $imageFields = [
        'images',
    ];

    protected $fillable = [
        'product_id',
        'unit_id',
        'sku',
        'price',
        'sale_price',
        'minimum_sale_quantity',
        'sale_quantity_increment',
        'low_stock_threshold',
        'images',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'minimum_sale_quantity' => 'decimal:3',
            'sale_quantity_increment' => 'decimal:3',
            'low_stock_threshold' => 'integer',
            'images' => 'array',
            'status' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Variant $variant): void {
            DB::afterCommit(function () use ($variant): void {
                app(PushNotificationService::class)->variantCreated(
                    $variant->fresh(['product.category', 'product.brand', 'attributeValues.attribute', 'unit']) ?? $variant
                );
            });
        });

        static::forceDeleting(fn (Variant $variant): bool => ! $variant->hasTransactionHistory());
    }

    #[Scope]
    protected function withTransactionHistory(Builder $query): void
    {
        $query->whereHas('orderItems')
            ->orWhereHas('stockEntryItems')
            ->orWhereHas('stockAdjustmentItems')
            ->orWhereHas('stockMovements')
            ->orWhereHas('inventoryReservations')
            ->orWhereHas('inventory');
    }

    public function hasTransactionHistory(): bool
    {
        return static::withTrashed()->whereKey($this->getKey())->withTransactionHistory()->exists();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function historicalProduct(): BelongsTo
    {
        return $this->product()->withTrashed();
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }

    public function inventoryReservations(): HasMany
    {
        return $this->hasMany(InventoryReservation::class);
    }

    public function stockEntryItems(): HasMany
    {
        return $this->hasMany(StockEntryItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function stockAdjustmentItems(): HasMany
    {
        return $this->hasMany(StockAdjustmentItem::class);
    }

    public function attributeValues(): BelongsToMany
    {
        return $this->belongsToMany(AttributeValue::class);
    }

    public function flashSales()
    {
        return $this->belongsToMany(
            FlashSale::class,
            'flash_sale_variants',
            'variant_id',
            'flash_sale_id'
        )->withPivot([
            'sale_price',
            'quantity_limit',
            'sold_quantity',
        ])->withTimestamps();
    }

    public function productColorGallery(): BelongsTo
    {
        return $this->belongsTo(ProductColorGallery::class);
    }

    public function syncColorGallery(): void
    {
        $this->loadMissing('attributeValues.attribute');

        $colorValue = $this->attributeValues->first(
            fn ($value) => strtolower($value->attribute?->name ?? '') === 'color'
        );

        $galleryId = $colorValue
            ? ProductColorGallery::query()
                ->where('product_id', $this->product_id)
                ->where('attribute_value_id', $colorValue->id)
                ->value('id')
            : null;

        if ($this->product_color_gallery_id !== $galleryId) {
            $this->forceFill([
                'product_color_gallery_id' => $galleryId,
            ])->saveQuietly();
        }
    }
}
