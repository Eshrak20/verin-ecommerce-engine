<?php

namespace App\Filament\Resources\StockEntries\Pages;

use App\Filament\Resources\StockEntries\Schemas\StockEntryEditForm;
use App\Filament\Resources\StockEntries\StockEntryResource;
use App\Services\StockEntryPostingService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use App\Filament\Resources\Pages\BaseEditRecord;
use Filament\Schemas\Schema;

class EditStockEntry extends BaseEditRecord
{
    protected static string $resource = StockEntryResource::class;

    public function form(Schema $schema): Schema
    {
        return StockEntryEditForm::configure($schema);
    }

    protected function beforeFill(): void
    {
        if ($this->record->status !== 'draft') {
            $this->redirect(
                StockEntryResource::getUrl('view', [
                    'record' => $this->record,
                ])
            );
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('post')
                ->label('Post Stock Entry')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Post Stock Entry')
                ->modalDescription(
                    'Once posted, this stock entry and its items cannot be edited. Do you want to continue?'
                )
                ->action(function (): void {
                    try {
                        app(StockEntryPostingService::class)
                            ->post($this->record);

                        Notification::make()
                            ->title('Stock Entry Posted')
                            ->body(
                                'The stock entry has been posted successfully.'
                            )
                            ->success()
                            ->send();

                        $this->redirect(
                            StockEntryResource::getUrl('view', [
                                'record' => $this->record,
                            ])
                        );
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Unable to Post Stock Entry')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}