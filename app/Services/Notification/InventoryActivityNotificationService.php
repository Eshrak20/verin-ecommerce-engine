<?php

namespace App\Services\Notification;

use App\Filament\Resources\InventoryReservations\InventoryReservationResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\StockAdjustments\StockAdjustmentResource;
use App\Models\InventoryReservation;
use App\Models\Product;
use App\Models\StockAdjustment;
use App\Models\StoreActivityNotification;
use App\Models\Variant;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class InventoryActivityNotificationService
{
    public function __construct(private NotificationDeliveryService $delivery) {}

    public function productCreated(Product $product): void
    {
        if (! $product->variants()->exists()) {
            return;
        }

        $product->loadMissing('category', 'brand', 'variants');
        $variants = $product->variants->map(fn ($variant): string => sprintf(
            '- SKU: %s | Price: %s | Sale: %s | Status: %s',
            $variant->sku ?: 'N/A',
            $variant->price,
            $variant->sale_price ?: 'N/A',
            $variant->status ? 'Active' : 'Inactive',
        ))->implode("\n");
        $adminUrl = ProductResource::getUrl('edit', ['record' => $product->getKey()], isAbsolute: true, panel: 'admin');
        $body = sprintf(
            "🎉 NEW PRODUCT ADDED!\n\nProduct: %s\nCategory: %s\nBrand: %s\nActive: %s\nVariants: %s\n\nVariant details:\n%s\n\nOpen in admin panel:\n%s",
            $product->name,
            $product->category?->name ?? 'N/A',
            $product->brand?->name ?? 'N/A',
            $product->is_active ? 'Yes' : 'No',
            $product->variants->count(),
            $variants ?: '- No variants found',
            $adminUrl,
        );

        $this->publish('product', '', $body, [
            'product_id' => $product->id,
            'slug' => $product->slug,
            'admin_url' => $adminUrl,
        ]);
    }

    public function variantCreated(Variant $variant): void
    {
        $variant->loadMissing('product.category', 'product.brand', 'attributeValues.attribute', 'unit');
        $product = $variant->product;
        $adminUrl = $product
            ? ProductResource::getUrl('edit', ['record' => $product->getKey()], isAbsolute: true, panel: 'admin')
            : ProductResource::getUrl('index', isAbsolute: true, panel: 'admin');
        $attributes = $variant->attributeValues
            ->map(fn ($value): string => "{$value->attribute?->name}: {$value->value}")
            ->implode(', ');
        $body = sprintf(
            "✨ NEW PRODUCT VARIANT ADDED!\n\nProduct: %s\nCategory: %s\nBrand: %s\nSKU: %s\nAttributes: %s\nRegular Price: %s\nSale Price: %s\nUnit: %s\nStatus: %s\nLow Stock Threshold: %s\n\nOpen in admin panel:\n%s",
            $product?->name ?? 'Unknown product',
            $product?->category?->name ?? 'N/A',
            $product?->brand?->name ?? 'N/A',
            $variant->sku ?: 'N/A',
            $attributes ?: 'N/A',
            $variant->price,
            $variant->sale_price ?: 'N/A',
            $variant->unit?->name ?? 'N/A',
            $variant->status ? 'Active' : 'Inactive',
            $variant->low_stock_threshold,
            $adminUrl,
        );

        $this->publish('variant', '', $body, [
            'product_id' => $product?->id,
            'variant_id' => $variant->id,
            'sku' => $variant->sku,
            'admin_url' => $adminUrl,
        ]);
    }

    public function stockAdjustmentApproved(StockAdjustment $adjustment): void
    {
        $adjustment->loadMissing('items.variant.product', 'stockEntry');
        $items = $adjustment->items->map(fn ($item): string => sprintf(
            '- %s (%s): %s → %s (%s%s)',
            $item->variant?->product?->name ?? 'Unknown product',
            $item->variant?->sku ?? 'N/A',
            $this->quantity($item->system_quantity),
            $this->quantity($item->actual_quantity),
            $item->difference > 0 ? '+' : '',
            $this->quantity($item->difference),
        ))->implode("\n");
        $adminUrl = StockAdjustmentResource::getUrl('view', ['record' => $adjustment->getKey()], isAbsolute: true, panel: 'admin');
        $body = sprintf(
            "🔧 STOCK ADJUSTMENT APPROVED!\n\nReference: %s\nReason: %s\nStatus: %s\nStock Entry: %s\nApproved At: %s\n\nItems (system → actual, difference):\n%s\n\nOpen in admin panel:\n%s",
            $adjustment->reference_no ?: 'N/A',
            $adjustment->reason?->label() ?? 'N/A',
            $adjustment->status ?? 'approved',
            $adjustment->stockEntry?->reference_no ?? 'N/A',
            $adjustment->approved_at?->format('d M Y h:i A') ?? 'N/A',
            $items ?: '- No items found',
            $adminUrl,
        );

        $this->publish('stock_adjustment', '', $body, [
            'stock_adjustment_id' => $adjustment->id,
            'reference_no' => $adjustment->reference_no,
            'admin_url' => $adminUrl,
        ]);
    }

    public function reservationChanged(InventoryReservation $reservation): void
    {
        $reservation->loadMissing('variant.product', 'variant.inventory', 'order');
        $totalStock = (float) ($reservation->variant?->inventory?->on_hand ?? 0);
        $reservedStock = (float) ($reservation->variant?->inventory?->reserved ?? 0);
        $availableStock = max(0, $totalStock - $reservedStock);
        $adminUrl = InventoryReservationResource::getUrl('edit', ['record' => $reservation->getKey()], isAbsolute: true, panel: 'admin');
        $orderUrl = $reservation->order
            ? OrderResource::getUrl('view', ['record' => $reservation->order->getKey()], isAbsolute: true, panel: 'admin')
            : null;
        $body = sprintf(
            "🔒 INVENTORY RESERVATION %s!\n\nProduct: %s\nSKU: %s\nQuantity: %s\nTotal stock: %s\nReserved now: %s\nAvailable stock: %s\nOrder: %s\nStatus: %s\nExpires At: %s\n\nReservation link:\n%s%s",
            strtoupper($reservation->status?->label() ?? 'UPDATED'),
            $reservation->variant?->product?->name ?? 'Unknown product',
            $reservation->variant?->sku ?? 'N/A',
            $this->quantity($reservation->quantity),
            $this->quantity($totalStock),
            $this->quantity($reservedStock),
            $this->quantity($availableStock),
            $reservation->order?->order_number ?? 'Manual reservation',
            $reservation->status?->label() ?? 'Unknown',
            $reservation->expires_at?->format('d M Y h:i A') ?? 'No expiry',
            $adminUrl,
            $orderUrl ? "\n\nOrder link:\n{$orderUrl}" : '',
        );

        $this->publish('inventory_reservation', '', $body, [
            'reservation_id' => $reservation->id,
            'variant_id' => $reservation->variant_id,
            'order_id' => $reservation->order_id,
            'status' => $reservation->status?->value,
            'total_stock' => $totalStock,
            'reserved_stock' => $reservedStock,
            'available_stock' => $availableStock,
            'admin_url' => $adminUrl,
        ]);
    }

    private function publish(string $type, string $title, string $body, array $data): void
    {
        if (! Schema::hasTable('store_activity_notifications')) {
            return;
        }

        StoreActivityNotification::query()->create([
            'type' => $type,
            'title' => $title,
            'body' => Str::limit($body, 3900, '...'),
            'data' => $data,
            'published_at' => now(),
        ]);

        $this->delivery->queue([], $title, Str::limit($body, 3900, '...'), $data, telegramChannel: 'inventory');
    }

    private function quantity(float|string|int|null $quantity): string
    {
        return rtrim(rtrim(number_format((float) $quantity, 3, '.', ''), '0'), '.');
    }
}
