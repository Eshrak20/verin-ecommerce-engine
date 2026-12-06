<?php

namespace App\Filament\Resources\AutomationSettings\Tables;

use App\Filament\Filters\DateRangeFilter;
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
                    ->label('Configuration')
                    ->searchable(),
                TextColumn::make('mode')
                    ->label('Overall mode')
                    ->badge()
                    ->searchable(),
                TextColumn::make('fraud_mode')
                    ->label('Fraud mode')
                    ->badge()
                    ->tooltip('Automatic, manual, or disabled fraud checking for new orders.'),
                TextColumn::make('activeFraudProvider.name')
                    ->label('Primary fraud checker')
                    ->searchable(),
                TextColumn::make('fallbackFraudProvider.name')
                    ->label('Fallback fraud checker')
                    ->searchable(),
                IconColumn::make('auto_fraud_fallback_enabled')
                    ->label('Fraud fallback enabled')
                    ->boolean(),
                IconColumn::make('auto_confirm_orders')
                    ->label('Auto-confirm after fraud')
                    ->boolean(),
                TextColumn::make('courier_mode')
                    ->label('Courier mode')
                    ->badge()
                    ->tooltip('Automatic, manual, or disabled courier booking for new orders.'),
                TextColumn::make('fraud_review_threshold')
                    ->label('Review threshold %')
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
                DateRangeFilter::make(),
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
