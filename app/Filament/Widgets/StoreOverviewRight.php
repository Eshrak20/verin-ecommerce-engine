<?php

namespace App\Filament\Widgets;

use App\Models\Attribute;
use App\Models\InventoryReservation;
use App\Models\StockEntryItem;
use App\Models\Supplier;
use App\Models\Unit;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class StoreOverviewRight extends TableWidget
{

    protected static ?string $heading = 'Inventory & Operations';
    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('metric')
                    ->label('••••••••••••••••••••••••••••••••••••••••••••••••••••••••••••••••••')
                    ->icon(fn(array $record): string => $record['icon'])
                    ->iconColor(fn(array $record): string => $record['color'])
                    ->weight('bold')
                    ->size('lg'),

                TextColumn::make('value')
                    ->label('')
                    ->alignEnd()
                    ->weight('bold')
                    ->size('lg'),
            ])
            ->records(fn(): array => [
                [
                    'metric' => 'Attributes',
                    'value' => Attribute::count(),
                    'icon' => 'heroicon-o-tag',
                    'color' => 'success',
                ],
                [
                    'metric' => 'Units',
                    'value' => Unit::count(),
                    'icon' => 'heroicon-o-scale',
                    'color' => 'gray',
                ],
                [
                    'metric' => 'Suppliers',
                    'value' => Supplier::count(),
                    'icon' => 'heroicon-o-truck',
                    'color' => 'danger',
                ],
                [
                    'metric' => 'Stock Items',
                    'value' => StockEntryItem::count(),
                    'icon' => 'heroicon-o-archive-box',
                    'color' => 'primary',
                ],
                [
                    'metric' => 'Reservations',
                    'value' => InventoryReservation::count(),
                    'icon' => 'heroicon-o-bookmark',
                    'color' => 'warning',
                ],
            ])
            ->paginated(false)
            ->striped()
            ->deferLoading(false);
    }
}
