<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CronQueueSmokeTest implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        Log::info('Cron successfully processed a test queue job.', [
            'processed_at' => now()->toDateTimeString(),
        ]);
    }
}