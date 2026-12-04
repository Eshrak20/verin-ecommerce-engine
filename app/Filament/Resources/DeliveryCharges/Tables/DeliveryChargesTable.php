<?php

namespace App\Filament\Resources\DeliveryCharges\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DeliveryChargesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Delivery Rule')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('inside_dhaka_charge')
                    ->label('Inside Dhaka')
                    ->money('BDT')
                    ->sortable()
                    ->color('success'),

                TextColumn::make('outside_dhaka_charge')
                    ->label('Outside Dhaka')
                    ->money('BDT')
                    ->sortable()
                    ->color('info'),

                TextColumn::make('products_count')
                    ->counts('products')
                    ->label('Assigned Products')
                    ->badge()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}