<?php

namespace App\Filament\Widgets;

use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockEntryItem;
use App\Models\SubCategory;
use App\Models\Supplier;
use App\Models\Unit;
use Filament\Widgets\Widget;

class OverviewStats extends Widget
{
    protected string $view = 'filament.widgets.overview-stats';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    public function getStats(): array
    {
        return [
            [
                'name' => 'Products',
                'value' => Product::count(),
                'icon' => 'heroicon-o-cube',
                'color' => 'primary',
            ],
            [
                'name' => 'Categories',
                'value' => Category::count(),
                'icon' => 'heroicon-o-squares-2x2',
                'color' => 'info',
            ],
            [
                'name' => 'Subcategories',
                'value' => SubCategory::count(),
                'icon' => 'heroicon-o-rectangle-group',
                'color' => 'info',
            ],
            [
                'name' => 'Brands',
                'value' => Brand::count(),
                'icon' => 'heroicon-o-building-storefront',
                'color' => 'warning',
            ],
            [
                'name' => 'Attributes',
                'value' => Attribute::count(),
                'icon' => 'heroicon-o-tag',
                'color' => 'success',
            ],
            [
                'name' => 'Units',
                'value' => Unit::count(),
                'icon' => 'heroicon-o-scale',
                'color' => 'gray',
            ],
            [
                'name' => 'Suppliers',
                'value' => Supplier::count(),
                'icon' => 'heroicon-o-truck',
                'color' => 'danger',
            ],
            [
                'name' => 'Stock Items',
                'value' => StockEntryItem::count(),
                'icon' => 'heroicon-o-archive-box',
                'color' => 'primary',
            ],
        ];
    }
}