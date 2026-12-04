<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\OverviewStats;
use App\Filament\Widgets\ProductCreationChart;
use App\Filament\Widgets\PromotionStats;
use App\Filament\Widgets\StockEntryChart;
use App\Filament\Widgets\StoreOverviewLeft;
use App\Filament\Widgets\StoreOverviewRight;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getColumns(): int|array
    {
        return [
            'default' => 1,
            'lg' => 2,
        ];
    }
    // public function getHeaderWidgets(): array
    // {
    //     return [
    //         StoreOverviewLeft::class,
    //         StoreOverviewRight::class,
    //     ];
    // }
    public function getWidgets(): array
    {
        return [
            PromotionStats::class,
            ProductCreationChart::class,
            StockEntryChart::class,
            StoreOverviewLeft::class,
            StoreOverviewRight::class,
        ];
    }
}
