<?php

namespace App\Filament\Resources\StockEntries\Tables;

use App\Filament\Filters\DateRangeFilter;
use App\Filament\Resources\StockEntries\StockEntryResource;
use App\Models\StockEntry;
use App\Services\StockEntryPostingService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use RuntimeException;

class StockEntriesTable
{
    /**
     * Format a date and time consistently.
     */
    private static function formatDateTime(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        return Carbon::parse($value)->format('d M Y, h:i A');
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('Entry ID')
                    ->alignCenter()
                    ->copyable()
                    ->copyMessage('Entry ID copied')
                    ->copyMessageDuration(1500)
                    ->sortable(),

                TextColumn::make('reference_no')
                    ->label('Reference No.')
                    ->alignCenter()
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Reference number copied')
                    ->copyMessageDuration(1500),

                TextColumn::make('supplier.name')
                    ->label('Supplier')
                    ->searchable()
                    ->sortable()
                    ->placeholder('No supplier'),

                TextColumn::make('challan_no')
                    ->label('Challan No.')
                    ->alignCenter()
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Challan number copied')
                    ->copyMessageDuration(1500)
                    ->placeholder('N/A'),

                TextColumn::make('entry_date')
                    ->label('Entry Date')
                    ->alignCenter()
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->alignCenter()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'posted' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Items')
                    ->alignCenter()
                    ->sortable(),

                TextColumn::make('creator.name')
                    ->label('Created By')
                    ->searchable()
                    ->placeholder('Unknown user')
                    ->description(
                        fn (StockEntry $record): string => $record->creator?->roles
                            ?->pluck('name')
                            ->implode(', ') ?: 'No role assigned'
                    ),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->alignCenter()
                    ->formatStateUsing(
                        fn ($state): ?string => self::formatDateTime($state)
                    )
                    ->placeholder('Not available')
                    ->sortable(),
            ])
            ->filters([
                DateRangeFilter::make(),
                TrashedFilter::make()
                    ->label('Archived entries')
                    ->trueLabel('Include archived entries')
                    ->falseLabel('Only archived entries'),
            ])
            ->recordUrl(
                fn (StockEntry $record): ?string => $record->trashed()
                    ? null
                    : StockEntryResource::getUrl('view', ['record' => $record])
            )
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make()
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->url(
                        fn (StockEntry $record): string => StockEntryResource::getUrl(
                            'view',
                            ['record' => $record]
                        )
                    )
                    ->visible(fn (StockEntry $record): bool => ! $record->trashed()),

                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil')
                    ->visible(
                        fn (StockEntry $record): bool => ! $record->trashed() && $record->status === 'draft'
                    ),

                Action::make('post')
                    ->label('Post')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Post Stock Entry')
                    ->modalDescription(
                        'Posting this stock entry will update inventory quantities. This action cannot be undone.'
                    )
                    ->visible(
                        fn (StockEntry $record): bool => ! $record->trashed() && $record->status === 'draft'
                    )
                    ->action(function (
                        StockEntry $record,
                        StockEntryPostingService $postingService
                    ): void {
                        try {
                            $postingService->post($record);

                            Notification::make()
                                ->title('Stock entry posted')
                                ->success()
                                ->send();
                        } catch (RuntimeException $e) {
                            Notification::make()
                                ->title('Unable to post stock entry')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                DeleteAction::make()
                    ->label('Archive')
                    ->icon('heroicon-o-trash')
                    ->modalHeading('Archive stock entry')
                    ->modalDescription('Hide this stock entry from the main list while keeping its history.')
                    ->modalSubmitActionLabel('Archive')
                    ->successNotificationTitle('Stock entry archived')
                    ->visible(
                        fn (StockEntry $record): bool => ! $record->trashed() && $record->status === 'draft'
                    ),

                Action::make('invoice')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->tooltip('View Purchase Invoice')
                    ->visible(
                        fn (StockEntry $record): bool => ! $record->trashed() && $record->status === 'posted'
                    )
                    ->url(
                        fn (StockEntry $record): string => route(
                            'stock-entries.invoice',
                            ['stockEntry' => $record]
                        )
                    )
                    ->openUrlInNewTab(),

                RestoreAction::make()
                    ->label('Restore')
                    ->visible(fn (StockEntry $record): bool => $record->trashed()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archive selected entries')
                        ->modalHeading('Archive selected stock entries')
                        ->modalDescription('Hide the selected entries from the main list while keeping their history.')
                        ->modalSubmitActionLabel('Archive'),
                    RestoreBulkAction::make()
                        ->label('Restore selected entries')
                        ->modalHeading('Restore selected stock entries'),
                ]),
            ]);
    }
}
