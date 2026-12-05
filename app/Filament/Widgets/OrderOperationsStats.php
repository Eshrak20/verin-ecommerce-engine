<?php

namespace App\Filament\Widgets;

use App\Services\Order\OrderReportService;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderOperationsStats extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $report = app(OrderReportService::class)->summary(30);

        return [
            Stat::make('Orders (30 days)', $report['order_count'])
                ->description('All order statuses')->color('primary'),
            Stat::make('Revenue', 'BDT '.number_format($report['revenue'], 0))
                ->description('Excluding cancelled/refunded')->color('success'),
            Stat::make('Fraud API calls', $report['fraud_api_calls'])
                ->description("{$report['fraud_api_successes']} successful / {$report['fraud_api_failures']} failed")
                ->color('warning'),
            Stat::make('Courier API calls', $report['courier_api_calls'])
                ->description("{$report['courier_api_successes']} successful / {$report['courier_api_failures']} failed")
                ->color('info'),
            Stat::make('Cancelled orders', $report['cancelled_count'])
                ->description('With recorded reasons')->color('danger'),
        ];
    }
}
