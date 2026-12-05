<?php

namespace App\Filament\Widgets;

use App\Services\Order\OrderReportService;
use Filament\Widgets\ChartWidget;

class OrderStatusChart extends ChartWidget
{
    protected ?string $heading = 'Order status (30 days)';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $statuses = app(OrderReportService::class)->summary(30)['status_counts'];

        return [
            'datasets' => [[
                'label' => 'Orders',
                'data' => array_values($statuses),
                'backgroundColor' => ['#f59e0b', '#3b82f6', '#06b6d4', '#22c55e', '#ef4444', '#64748b'],
            ]],
            'labels' => array_map(
                fn (string $status): string => str($status)->headline()->toString(),
                array_keys($statuses),
            ),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
