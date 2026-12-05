<?php

namespace App\Services\Notification;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\StockEntries\StockEntryResource;
use App\Models\InventoryReservation;
use App\Models\Order;
use App\Models\Product;
use App\Models\PushSubscription;
use App\Models\StockAdjustment;
use App\Models\StockEntry;
use App\Models\StoreActivityNotification;
use App\Models\User;
use App\Models\Variant;
use App\Notifications\PushDatabaseNotification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PushNotificationService
{
    public function __construct(
        private NotificationDeliveryService $delivery,
        private LowStockNotificationService $lowStock,
        private FirebaseNotificationService $firebase,
        private TelegramNotificationService $telegram,
        private InventoryActivityNotificationService $inventoryActivity,
    ) {}

    public function notifyUser(
        User $user,
        string $title,
        string $body,
        array $data = [],
        ?string $telegramChannel = null,
        bool $sendGlobalTelegram = true,
    ): void {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        $user->notify(new PushDatabaseNotification($title, $body, $data));
        $this->queueDelivery(
            $user->pushSubscriptions()->pluck('id')->all(),
            $title,
            $body,
            $data,
            $telegramChannel,
            $sendGlobalTelegram,
        );
    }

    public function orderPlaced(Order $order): void
    {
        $this->storeActivity(
            'order',
            '🛍️ A customer just purchased this product!',
            'A new order has been placed in the store.',
            ['order_id' => $order->id, 'order_number' => $order->order_number],
            dispatchPush: false,
        );

        $order->loadMissing('items');
        $items = $order->items->map(fn ($item): string => sprintf(
            '- %s × %s — %s %s',
            $item->product_name,
            $item->quantity,
            $order->currency,
            $item->line_total,
        ))->implode("\n");
        $adminUrl = OrderResource::getUrl('view', ['record' => $order->getKey()], isAbsolute: true, panel: 'admin');
        $message = sprintf(
            "🛍️ New order received!\n\nOrder: %s\nCustomer: %s\nPhone: %s\nEmail: %s\nTotal: %s %s\nPayment: %s\nStatus: %s\n\nItems:\n%s\n\nOpen in admin panel:\n%s",
            $order->order_number,
            $order->customer_name,
            $order->customer_phone,
            $order->customer_email ?: 'Not provided',
            $order->currency,
            $order->total_amount,
            $order->payment_method?->value ?? 'Unknown',
            $order->status?->value ?? 'Unknown',
            $items ?: '- No items found',
            $adminUrl,
        );

        $this->queueDelivery([], '🛍️ NEW ORDER RECEIVED!', Str::limit($message, 3900, '...'), [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
        ], telegramChannel: 'orders');

        $this->checkLowStockForOrder($order);
    }

    public function orderStatusChanged(Order $order): void
    {
        [$title, $body] = match ($order->status->value) {
            'confirmed' => ['🎉 Your order is confirmed!', "Order {$order->order_number} has been confirmed."],
            'processing' => ['📦 Your order is being prepared!', "Order {$order->order_number} is being prepared."],
            'shipped' => ['🚚 Your order is on the way!', "Order {$order->order_number} has been shipped."],
            'delivered' => ['✅ Your order was delivered!', "Order {$order->order_number} has been delivered."],
            'cancelled' => ['Order cancelled', "Order {$order->order_number} has been cancelled."],
            'returned' => ['Order returned', "Order {$order->order_number} has been marked as returned."],
            'refunded' => ['Payment refunded', "Order {$order->order_number} has been refunded."],
            default => ['Order updated', "Order {$order->order_number} status is now {$order->status->value}."],
        };

        if ($order->user && ! $order->user->is_guest) {
            $this->notifyUser($order->user, $title, $body, [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ], telegramChannel: 'orders', sendGlobalTelegram: false);
        }

        $adminUrl = OrderResource::getUrl('view', ['record' => $order->getKey()], isAbsolute: true, panel: 'admin');
        $adminMessage = "{$title}\n\nOrder: {$order->order_number}\nCustomer: {$order->customer_name}\nPhone: {$order->customer_phone}\nTotal: {$order->currency} {$order->total_amount}\n\nOpen in admin panel:\n{$adminUrl}";
        $this->queueDelivery([], $title, Str::limit($adminMessage, 3900, '...'), [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
        ], telegramChannel: 'orders');

        $this->checkLowStockForOrder($order);
    }

    public function productCreated(Product $product): void
    {
        $this->inventoryActivity->productCreated($product);
    }

    public function variantCreated(Variant $variant): void
    {
        $this->inventoryActivity->variantCreated($variant);
    }

    public function stockAdjustmentApproved(StockAdjustment $adjustment): void
    {
        $this->inventoryActivity->stockAdjustmentApproved($adjustment);
    }

    public function reservationChanged(InventoryReservation $reservation): void
    {
        $this->inventoryActivity->reservationChanged($reservation);
    }

    public function stockPosted(StockEntry $stockEntry): void
    {
        $stockEntry->loadMissing('items.variant.product', 'supplier');
        $items = $stockEntry->items->map(fn ($item): string => sprintf(
            '- %s%s × %s',
            $item->variant?->product?->name ?? 'Unknown product',
            $item->variant?->sku ? " ({$item->variant->sku})" : '',
            $this->formatQuantity((float) $item->quantity),
        ))->implode("\n");
        $totalQuantity = $stockEntry->items->sum(fn ($item): float => (float) $item->quantity);
        $totalCost = $stockEntry->items->sum(fn ($item): float => (float) $item->total_cost);
        $adminUrl = StockEntryResource::getUrl('view', ['record' => $stockEntry->getKey()], isAbsolute: true, panel: 'admin');
        $message = sprintf(
            "📦 STOCK ENTRY POSTED!\n\nReference: %s\nSupplier: %s\nEntry Date: %s\nTotal Items: %s\nTotal Quantity: %s\nTotal Cost: %s\n\nProducts:\n%s\n\nOpen in admin panel:\n%s",
            $stockEntry->reference_no ?: 'N/A',
            $stockEntry->supplier?->name ?? 'N/A',
            $stockEntry->entry_date?->format('d M Y') ?? 'N/A',
            $stockEntry->items->count(),
            $this->formatQuantity($totalQuantity),
            number_format($totalCost, 2),
            $items ?: '- No products found',
            $adminUrl,
        );

        $this->storeActivity('stock', '', Str::limit($message, 3900, '...'), [
            'stock_entry_id' => $stockEntry->id,
            'reference_no' => $stockEntry->reference_no,
            'admin_url' => $adminUrl,
            'message' => $message,
        ], telegramChannel: 'store');

        $this->checkLowStock($stockEntry->items->pluck('variant'));
    }

    public function checkLowStockForOrder(Order $order): void
    {
        $order->loadMissing('items.variant.product');
        $this->checkLowStock($order->items->pluck('variant'));
    }

    /** @param iterable<int, Variant|null> $variants */
    public function checkLowStock(iterable $variants): void
    {
        $this->lowStock->check($variants);
    }

    public function storeActivity(
        string $type,
        string $title,
        string $body,
        array $data = [],
        bool $dispatchPush = true,
        ?string $telegramChannel = 'store',
    ): StoreActivityNotification {
        if (! Schema::hasTable('store_activity_notifications')) {
            return new StoreActivityNotification;
        }

        $activity = StoreActivityNotification::query()->create([
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'published_at' => now(),
        ]);

        if ($dispatchPush) {
            $this->queueDelivery(PushSubscription::query()->pluck('id')->all(), $title, $body, $data, $telegramChannel);
        }

        return $activity;
    }

    public function deliver(
        array $subscriptionIds,
        string $title,
        string $body,
        array $data = [],
        ?string $telegramChannel = null,
        bool $sendGlobalTelegram = true,
    ): void {
        $this->delivery->deliver($subscriptionIds, $title, $body, $data, $telegramChannel, $sendGlobalTelegram);
    }

    /** @return array{project_id: string, message: string} */
    public function testFirebaseConnection(): array
    {
        return $this->firebase->testConnection();
    }

    /** @return array{bot: string, checked_chat_ids: int, message: string} */
    public function testTelegramConnection(?string $telegramChannel = null): array
    {
        return $this->telegram->testConnection($telegramChannel);
    }

    public function sendSystemQueueFailure(string $queue, string $job, int $attempts, ?string $orderNumber = null): void
    {
        $this->telegram->sendSystemQueueFailure($queue, $job, $attempts, $orderNumber);
    }

    private function queueDelivery(
        array $subscriptionIds,
        string $title,
        string $body,
        array $data,
        ?string $telegramChannel = null,
        bool $sendGlobalTelegram = true,
    ): void {
        $this->delivery->queue($subscriptionIds, $title, $body, $data, $telegramChannel, $sendGlobalTelegram);
    }

    private function formatQuantity(float $quantity): string
    {
        return rtrim(rtrim(number_format($quantity, 3, '.', ''), '0'), '.');
    }
}
