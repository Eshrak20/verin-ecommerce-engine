<?php

namespace App\Services\Notification;

use App\Services\Integration\IntegrationSettingsService;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class TelegramNotificationService
{
    public function __construct(private IntegrationSettingsService $settings) {}

    public function send(string $chatId, string $title, string $body, ?string $channel = null): void
    {
        $credentials = $this->settings->telegramCredentials($channel);
        if (! $this->settings->telegramEnabled($channel) || ! filled($credentials['telegram_bot_token'] ?? null)) {
            return;
        }

        $response = Http::post("https://api.telegram.org/bot{$credentials['telegram_bot_token']}/sendMessage", [
            'chat_id' => $chatId,
            'text' => trim("{$title}\n\n{$body}"),
        ]);

        $this->throwTelegramError($response);
    }

    /**
     * @return array{bot: string, checked_chat_ids: int, message: string}
     */
    public function testConnection(?string $channel = null): array
    {
        $credentials = $this->settings->telegramCredentials($channel);
        $botToken = $credentials['telegram_bot_token'] ?? null;

        if (! is_string($botToken) || $botToken === '') {
            throw new RuntimeException('Telegram bot token has not been configured.');
        }

        $botResponse = Http::get("https://api.telegram.org/bot{$botToken}/getMe");
        $this->throwTelegramError($botResponse);
        $chatIds = $this->chatIds($channel);

        foreach ($chatIds as $chatId) {
            $response = Http::get("https://api.telegram.org/bot{$botToken}/getChat", ['chat_id' => $chatId]);
            $this->throwTelegramError($response);
        }

        $bot = $botResponse->json('result.username') ?? $botResponse->json('result.first_name') ?? 'configured bot';

        return [
            'bot' => (string) $bot,
            'checked_chat_ids' => count($chatIds),
            'message' => count($chatIds) > 0
                ? 'Telegram bot and configured chat IDs are valid.'
                : 'Telegram bot token is valid. Add admin chat IDs to validate chat access too.',
        ];
    }

    public function sendSystemQueueFailure(string $queue, string $job, int $attempts, ?string $orderNumber = null): void
    {
        $body = sprintf(
            "🚨 QUEUE JOB FAILED!\n\nQueue: %s\nJob: %s\nOrder: %s\nAttempts: %s\n\nAction: Check failed jobs and payment verification.\n\nVerin Ecommerce • System Monitoring",
            $queue,
            $job,
            $orderNumber ?: 'Not available',
            $attempts,
        );

        try {
            foreach ($this->chatIds('system') as $chatId) {
                $this->send($chatId, '', $body, 'system');
            }
        } catch (\Throwable $exception) {
            report($exception);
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

    private function throwTelegramError(Response $response): void
    {
        if ($response->successful() && $response->json('ok') === true) {
            return;
        }

        throw new RuntimeException((string) ($response->json('description') ?? 'Telegram rejected the request.'));
    }
}
