<?php

namespace App\Filament\Resources\Units\Tables;

use App\Filament\Filters\DateRangeFilter;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UnitsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('symbol')
                    ->searchable(),

                TextColumn::make('unit_type')
                    ->label('Type')
                    ->sortable(),

                TextColumn::make('baseUnit.name')
                    ->label('Base Unit'),

                TextColumn::make('conversion_factor')
                    ->label('Factor')
                    ->numeric(),

            ])
            ->filters([
                DateRangeFilter::make(),
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
