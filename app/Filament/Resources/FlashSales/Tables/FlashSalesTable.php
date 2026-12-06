<?php

namespace App\Filament\Resources\FlashSales\Tables;

use App\Filament\Filters\DateRangeFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FlashSalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Flash Sale')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('variants.product.name')
                    ->label('Products')
                    ->badge()
                    ->separator(',')
                    ->limitList(3)
                    ->expandableLimitedList()
                    ->placeholder('No products'),

                TextColumn::make('starts_at')
                    ->label('Starts At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),

                TextColumn::make('ends_at')
                    ->label('Ends At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),

                TextColumn::make('countdown')
                    ->label('Time Remaining')
                    ->state(function ($record): string {
                        if (! $record->ends_at) {
                            return 'No end date';
                        }

                        $now = now();
                        $end = $record->ends_at;

                        if ($end->isPast()) {
                            return 'Expired';
                        }

                        if ($record->starts_at && $record->starts_at->isFuture()) {
                            return 'Not started';
                        }

                        $days = (int) $now->diffInDays($end);
                        $hours = (int) $now->copy()->addDays($days)->diffInHours($end);
                        $minutes = (int) $now->copy()
                            ->addDays($days)
                            ->addHours($hours)
                            ->diffInMinutes($end);

                        return "{$days}d {$hours}h {$minutes}m";
                    })
                    ->badge()
                    ->color(function ($record): string {
                        if (! $record->ends_at || $record->ends_at->isPast()) {
                            return 'danger';
                        }

                        if ($record->starts_at && $record->starts_at->isFuture()) {
                            return 'gray';
                        }

                        return 'success';
                    }),

                IconColumn::make('is_active')
                    ->label('Active')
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

                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
