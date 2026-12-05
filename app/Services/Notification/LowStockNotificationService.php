<?php

namespace App\Services\Notification;

use App\Models\LowStockAlert;
use App\Models\Variant;
use Illuminate\Support\Facades\Schema;

class LowStockNotificationService
{
    public function __construct(private NotificationDeliveryService $delivery) {}

    /** @param iterable<int, Variant|null> $variants */
    public function check(iterable $variants): void
    {
        if (! Schema::hasTable('low_stock_alerts')) {
            return;
        }

        foreach ($variants as $variant) {
            if (! $variant instanceof Variant) {
                continue;
            }

            $variant->loadMissing(['inventory', 'product']);
            if (! $variant->inventory) {
                continue;
            }

            $available = max(0, (float) $variant->inventory->on_hand - (float) $variant->inventory->reserved);
            $threshold = (int) $variant->low_stock_threshold;
            $existingAlert = LowStockAlert::query()->where('variant_id', $variant->id)->first();

            if ($available > $threshold) {
                $existingAlert?->delete();

                continue;
            }

            if ($existingAlert && $available >= (float) $existingAlert->last_notified_available) {
                continue;
            }

            $body = sprintf(
                "⚠️ LOW STOCK ALERT!\n\nProduct: %s\nSKU: %s\nAvailable Stock: %s\nMinimum Stock: %s\n\nAction: Restock required.\n\nVerin Ecommerce • Inventory Management",
                $variant->product?->name ?? 'Unknown product',
                $variant->sku ?: 'N/A',
                $this->formatQuantity($available),
                $threshold,
            );

            $this->delivery->queue(
                [],
                '⚠️ LOW STOCK ALERT!',
                $body,
                ['variant_id' => $variant->id, 'available' => $available, 'threshold' => $threshold],
                telegramChannel: 'inventory',
            );

            LowStockAlert::query()->updateOrCreate(
                ['variant_id' => $variant->id],
                ['last_notified_available' => $available, 'last_notified_at' => now()],
            );
        }
    }

    private function formatQuantity(float $quantity): string
    {
        return rtrim(rtrim(number_format($quantity, 3, '.', ''), '0'), '.');
    }
}
