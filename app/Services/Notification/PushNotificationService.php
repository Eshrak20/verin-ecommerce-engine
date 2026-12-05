<?php

namespace App\Services\Notification;

use App\Jobs\SendPushNotification;
use App\Models\Order;
use App\Models\Product;
use App\Models\PushSubscription;
use App\Models\StockEntry;
use App\Models\StoreActivityNotification;
use App\Models\User;
use App\Notifications\PushDatabaseNotification;
use App\Services\Integration\IntegrationSettingsService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class PushNotificationService
{
    public function __construct(private IntegrationSettingsService $settings) {}

    public function notifyUser(User $user, string $title, string $body, array $data = []): void
    {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        $user->notify(new PushDatabaseNotification($title, $body, $data));

        $this->queueDelivery($user->pushSubscriptions()->pluck('id')->all(), $title, $body, $data);
    }

    public function orderPlaced(Order $order): void
    {
        $this->storeActivity(
            'order',
            '🛍️ A customer just purchased this product!',
            'A new order has been placed in the store.',
            ['order_id' => $order->id, 'order_number' => $order->order_number],
        );
    }

    public function orderStatusChanged(Order $order): void
    {
        if (! $order->user || $order->user->is_guest) {
            return;
        }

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

        $this->notifyUser($order->user, $title, $body, ['order_id' => $order->id, 'order_number' => $order->order_number]);
    }

    public function productCreated(Product $product): void
    {
        $this->storeActivity('product', '🎉 New product just arrived!', "{$product->name} is now available.", [
            'product_id' => $product->id,
            'slug' => $product->slug,
        ]);
    }

    public function stockPosted(StockEntry $stockEntry): void
    {
        $this->storeActivity('stock', '📦 Stock has been replenished!', 'New products are back in stock.', [
            'stock_entry_id' => $stockEntry->id,
            'reference_no' => $stockEntry->reference_no,
        ]);
    }

    public function storeActivity(string $type, string $title, string $body, array $data = []): StoreActivityNotification
    {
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

        $this->queueDelivery(
            PushSubscription::query()->pluck('id')->all(),
            $title,
            $body,
            $data,
        );

        return $activity;
    }

    public function deliver(array $subscriptionIds, string $title, string $body, array $data = []): void
    {
        if (! Schema::hasTable('push_subscriptions')) {
            return;
        }

        $subscriptions = PushSubscription::query()->whereIn('id', $subscriptionIds)->get();
        $credentials = $this->settings->notificationCredentials();
        $config = $this->settings->notificationSettings();

        foreach ($subscriptions as $subscription) {
            if ($subscription->provider === 'firebase' && ($credentials['firebase_server_key'] ?? null)) {
                $response = Http::withToken($credentials['firebase_server_key'])
                    ->post('https://fcm.googleapis.com/fcm/send', [
                        'to' => $subscription->token,
                        'notification' => ['title' => $title, 'body' => $body],
                        'data' => collect($data)->map(fn (mixed $value): string => (string) $value)->all(),
                    ]);

                if ($response->status() === 404 || $response->json('failure') > 0) {
                    $subscription->delete();
                }
            }

            if ($subscription->provider === 'telegram' && ($credentials['telegram_bot_token'] ?? null)) {
                Http::post("https://api.telegram.org/bot{$credentials['telegram_bot_token']}/sendMessage", [
                    'chat_id' => $subscription->token,
                    'text' => "{$title}\n\n{$body}",
                ]);
            }

            $subscription->update(['last_used_at' => now()]);
        }

        if (($credentials['telegram_bot_token'] ?? null) && filled($config['telegram_chat_ids'] ?? null)) {
            foreach (preg_split('/[,\s]+/', (string) $config['telegram_chat_ids'], -1, PREG_SPLIT_NO_EMPTY) as $chatId) {
                Http::post("https://api.telegram.org/bot{$credentials['telegram_bot_token']}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => "{$title}\n\n{$body}",
                ]);
            }
        }
    }

    private function queueDelivery(array $subscriptionIds, string $title, string $body, array $data): void
    {
        $credentials = $this->settings->notificationCredentials();
        $config = $this->settings->notificationSettings();
        $hasTelegramRecipients = filled($credentials['telegram_bot_token'] ?? null)
            && filled($config['telegram_chat_ids'] ?? null);

        if (($subscriptionIds !== [] || $hasTelegramRecipients) && Schema::hasTable('push_subscriptions')) {
            SendPushNotification::dispatch($subscriptionIds, $title, $body, $data);
        }
    }
}
