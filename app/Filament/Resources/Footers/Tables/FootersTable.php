<?php

namespace App\Filament\Resources\Footers\Tables;

use App\Filament\Actions\CloneRecordAction;
use App\Filament\Filters\DateRangeFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FootersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('description')
                    ->label('Description')
                    ->html()
                    ->limit(45)
                    ->lineClamp(2)
                    ->tooltip(fn (?string $state): ?string => blank($state) ? null : strip_tags($state))
                    ->searchable(),
            ])
            ->filters([
                DateRangeFilter::make(),
                //
            ])
            ->recordActions([
                EditAction::make(),
                CloneRecordAction::make(['title', 'slug']),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
