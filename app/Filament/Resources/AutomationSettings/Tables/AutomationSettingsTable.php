<?php

namespace App\Filament\Resources\AutomationSettings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AutomationSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('scope')
                    ->searchable(),
                TextColumn::make('mode')
                    ->badge()
                    ->searchable(),
                IconColumn::make('auto_fraud_check')
                    ->boolean(),
                IconColumn::make('auto_confirm_orders')
                    ->boolean(),
                IconColumn::make('auto_book_courier')
                    ->boolean(),
                TextColumn::make('fraud_review_threshold')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('activeCourierProvider.name')
                    ->searchable(),
                TextColumn::make('fallbackCourierProvider.name')
                    ->searchable(),
                IconColumn::make('auto_fallback_enabled')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
