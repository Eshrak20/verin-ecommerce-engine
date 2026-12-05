<?php

namespace App\Services\Notification;

use App\Jobs\SendPushNotification;
use App\Models\PushSubscription;
use App\Services\Integration\IntegrationSettingsService;
use Illuminate\Support\Facades\Schema;

class NotificationDeliveryService
{
    public function __construct(
        private IntegrationSettingsService $settings,
        private FirebaseNotificationService $firebase,
        private TelegramNotificationService $telegram,
    ) {}

    public function queue(
        array $subscriptionIds,
        string $title,
        string $body,
        array $data = [],
        ?string $telegramChannel = null,
        bool $sendGlobalTelegram = true,
    ): void {
        $config = $this->settings->telegramSettings($telegramChannel);
        $credentials = $this->settings->telegramCredentials($telegramChannel);
        $hasTelegramRecipients = $sendGlobalTelegram
            && $this->settings->telegramEnabled($telegramChannel)
            && filled($credentials['telegram_bot_token'] ?? null)
            && filled($config['telegram_chat_ids'] ?? null);

        if ($subscriptionIds !== [] || $hasTelegramRecipients) {
            SendPushNotification::dispatch(
                $subscriptionIds,
                $title,
                $body,
                $data,
                $telegramChannel,
                $sendGlobalTelegram,
            );
        }
    }

    public function deliver(
        array $subscriptionIds,
        string $title,
        string $body,
        array $data = [],
        ?string $telegramChannel = null,
        bool $sendGlobalTelegram = true,
    ): void {
        $subscriptions = Schema::hasTable('push_subscriptions')
            ? PushSubscription::query()->whereIn('id', $subscriptionIds)->get()
            : collect();

        foreach ($subscriptions as $subscription) {
            if ($subscription->provider === 'firebase') {
                $firebaseResult = $this->firebase->send($subscription->token, $title, $body, $data);

                if ($firebaseResult === false) {
                    $subscription->delete();

                    continue;
                }
            }

            if ($subscription->provider === 'telegram') {
                $this->telegram->send($subscription->token, $title, $body, $telegramChannel);
            }

            $subscription->update(['last_used_at' => now()]);
        }

        if ($sendGlobalTelegram) {
            foreach ($this->chatIds($telegramChannel) as $chatId) {
                $this->telegram->send($chatId, $title, $body, $telegramChannel);
            }
        }
    }

    /** @return array<int, string> */
    private function chatIds(?string $channel): array
    {
        return preg_split(
            '/[,\s]+/',
            (string) ($this->settings->telegramSettings($channel)['telegram_chat_ids'] ?? ''),
            -1,
            PREG_SPLIT_NO_EMPTY,
        ) ?: [];
    }
}
