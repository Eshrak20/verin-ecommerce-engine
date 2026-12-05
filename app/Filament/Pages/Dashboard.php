<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\OrderOperationsStats;
use App\Filament\Widgets\OrderStatusChart;
use App\Filament\Widgets\ProductCreationChart;
use App\Filament\Widgets\PromotionStats;
use App\Filament\Widgets\StockEntryChart;
use App\Filament\Widgets\StoreOverviewLeft;
use App\Filament\Widgets\StoreOverviewRight;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadOrderReport')
                ->label('Download order report')
                ->icon('heroicon-o-document-arrow-down')
                ->url(route('admin.reports.orders.pdf', ['days' => 30]))
                ->openUrlInNewTab(),
        ];
    }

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
            OrderOperationsStats::class,
            OrderStatusChart::class,
            ProductCreationChart::class,
            StockEntryChart::class,
            StoreOverviewLeft::class,
            StoreOverviewRight::class,
        ];
    }
}
