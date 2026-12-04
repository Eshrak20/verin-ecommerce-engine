<?php

namespace App\Filament\Widgets;

use App\Models\Brand;
use App\Models\Category;
use App\Models\FlashSale;
use App\Models\Product;
use App\Models\SubCategory;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class StoreOverviewLeft extends TableWidget
{
    protected static ?string $heading = 'Product Catalog';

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
                    'metric' => 'Products',
                    'value' => Product::count(),
                    'icon' => 'heroicon-o-cube',
                    'color' => 'primary',
                ],
                [
                    'metric' => 'Flash Sales',
                    'value' => FlashSale::count(),
                    'icon' => 'heroicon-o-bolt',
                    'color' => 'danger',
                ],
                [
                    'metric' => 'Categories',
                    'value' => Category::count(),
                    'icon' => 'heroicon-o-squares-2x2',
                    'color' => 'info',
                ],
                [
                    'metric' => 'Subcategories',
                    'value' => SubCategory::count(),
                    'icon' => 'heroicon-o-rectangle-group',
                    'color' => 'info',
                ],
                [
                    'metric' => 'Brands',
                    'value' => Brand::count(),
                    'icon' => 'heroicon-o-building-storefront',
                    'color' => 'warning',
                ],
            ])
            ->paginated(false)
            ->striped();
    }
}
