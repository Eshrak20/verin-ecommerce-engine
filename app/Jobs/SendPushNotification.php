<?php

namespace App\Jobs;

use App\Services\Notification\PushNotificationService;
use Illuminate\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPushNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public array $subscriptionIds,
        public string $title,
        public string $body,
        public array $data = [],
    ) {}

    /**
     * Execute the job.
     */
    public function handle(PushNotificationService $notifications): void
    {
        $notifications->deliver($this->subscriptionIds, $this->title, $this->body, $this->data);
    }
}
