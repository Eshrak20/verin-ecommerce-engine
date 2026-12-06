<?php

namespace App\Filament\Resources\InventoryReservations\Tables;

use App\Filament\Filters\DateRangeFilter;
use App\Filament\Resources\InventoryReservations\InventoryReservationResource;
use App\Models\InventoryReservation;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class InventoryReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('variant.historicalProduct.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('variant.sku')
                    ->label('SKU')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label('Reserved')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'reserved',
                        'success' => 'fulfilled',
                        'gray' => 'released',
                        'danger' => 'expired',
                    ])
                    ->sortable(),

                TextColumn::make('expires_at')
                    ->label('Expires At')
                    ->dateTime('d M, Y h:i A')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Reserved At')
                    ->dateTime('d M, Y h:i A')
                    ->sortable(),

                TextColumn::make('holding_time')
                    ->label('Held For')
                    ->state(fn ($record): ?string => self::holdingTime($record))
                    ->badge()
                    ->color(fn ($record): string => $record->status?->value === 'reserved'
                        ? 'warning'
                        : 'gray'),
            ])
            ->filters([
                DateRangeFilter::make(),
                TrashedFilter::make()
                    ->label('Archived reservations')
                    ->trueLabel('Include archived reservations')
                    ->falseLabel('Only archived reservations'),

                SelectFilter::make('status')
                    ->options([
                        'reserved' => 'Reserved',
                        'released' => 'Released',
                        'fulfilled' => 'Fulfilled',
                        'expired' => 'Expired',
                    ]),
            ])
            ->recordUrl(
                fn (InventoryReservation $record): ?string => $record->trashed()
                    ? null
                    : InventoryReservationResource::getUrl('edit', ['record' => $record])
            )
            ->recordActions([
                RestoreAction::make()
                    ->label('Restore')
                    ->visible(fn (InventoryReservation $record): bool => $record->trashed()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Archive selected reservations')
                        ->modalHeading('Archive selected reservations')
                        ->modalDescription('Hide the selected reservations from the main list while keeping their history.')
                        ->modalSubmitActionLabel('Archive'),
                    RestoreBulkAction::make()
                        ->label('Restore selected reservations')
                        ->modalHeading('Restore selected reservations'),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('10s');
    }

    private static function holdingTime(mixed $record): ?string
    {
        if (! $record->created_at) {
            return null;
        }

        $end = $record->status?->value === 'reserved'
            ? now()
            : ($record->updated_at ?? now());

        $seconds = max(0, Carbon::parse($record->created_at)->diffInSeconds($end));
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $remainingSeconds = $seconds % 60;

        return $hours > 0
            ? "{$hours}h {$minutes}m"
            : ($minutes > 0 ? "{$minutes}m {$remainingSeconds}s" : "{$remainingSeconds}s");
    }
}
