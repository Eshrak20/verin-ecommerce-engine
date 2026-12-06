<?php

namespace App\Filament\Resources\QueueJobs\Pages;

use App\Filament\Resources\QueueJobs\QueueJobResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class ListQueueJobs extends ListRecords
{
    protected static string $resource = QueueJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('processQueueNow')
                ->label('Process Queue Now')
                ->icon('heroicon-o-play')
                ->requiresConfirmation()
                ->modalHeading('Process pending queue jobs now?')
                ->modalDescription('This runs a short queue worker, processes available jobs, and exits when the queue is empty or after 20 seconds. It does not replace Supervisor or cPanel.')
                ->action(function (): void {
                    try {
                        Artisan::call('queue:work', [
                            'connection' => 'database',
                            '--queue' => 'payments,default',
                            '--sleep' => 1,
                            '--tries' => 4,
                            '--timeout' => 30,
                            '--stop-when-empty' => true,
                            '--max-time' => 20,
                        ]);

                        Notification::make()
                            ->title('Queue processing finished')
                            ->body('Pending jobs were processed until the queue became empty or the 20-second limit was reached.')
                            ->success()
                            ->send();
                    } catch (Throwable $exception) {
                        report($exception);

                        Notification::make()
                            ->title('Queue processing failed')
                            ->body($exception->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
            Action::make('restartWorkers')
                ->label('Signal Worker Restart')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalDescription('This tells currently running queue workers to restart gracefully after their current job. It does not start a worker.')
                ->action(function (): void {
                    Artisan::call('queue:restart');

                    Notification::make()
                        ->title('Worker restart signal sent')
                        ->body('Supervised workers will restart gracefully after their current job.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
