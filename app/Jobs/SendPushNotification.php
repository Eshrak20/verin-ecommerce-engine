<?php

namespace App\Jobs;

use App\Services\Notification\PushNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendPushNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public array $subscriptionIds,
        public string $title,
        public string $body,
        public array $data = [],
        public ?string $telegramChannel = null,
        public bool $sendGlobalTelegram = true,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(PushNotificationService $notifications): void
    {
        $notifications->deliver(
            $this->subscriptionIds,
            $this->title,
            $this->body,
            $this->data,
            $this->telegramChannel,
            $this->sendGlobalTelegram,
        );
    }
}
