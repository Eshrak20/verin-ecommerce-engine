<?php

namespace App\Filament\Resources\InventoryReservations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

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
            ])
            ->filters([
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
            ->defaultSort('created_at', 'desc');
    }
}
