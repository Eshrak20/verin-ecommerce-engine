<?php

namespace App\Filament\Resources\FailedQueueJobs\Pages;

use App\Filament\Resources\FailedQueueJobs\FailedQueueJobResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class ListFailedQueueJobs extends ListRecords
{
    protected static string $resource = FailedQueueJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('retryAll')
                ->label('Retry All Failed Jobs')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalDescription('This moves all failed jobs back to the pending queue. Review the exception details before retrying in bulk.')
                ->action(function (): void {
                    try {
                        Artisan::call('queue:retry', ['id' => ['all']]);

                        Notification::make()
                            ->title('Failed jobs queued for retry')
                            ->success()
                            ->send();
                    } catch (Throwable $exception) {
                        report($exception);

                        Notification::make()
                            ->title('Retry failed')
                            ->body($exception->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
