<?php

namespace App\Filament\Widgets;

use App\Models\StockEntry;
use Filament\Widgets\ChartWidget;

class StockEntryChart extends ChartWidget
{
    protected ?string $heading = '📥 Stock Entry Status';

    protected ?string $description = 'Stock entry distribution by status';

    protected int|string|array $columnSpan = 1;

    protected function getFilters(): ?array
    {
        return [
            'daily' => '📅 Daily',
            'weekly' => '📊 Weekly',
            'monthly' => '🗓️ Monthly',
            'yearly' => '📈 Yearly',
        ];
    }

    protected function getData(): array
    {
        $filter = $this->filter ?? 'daily';

        return match ($filter) {
            'daily' => $this->getDailyData(),
            'weekly' => $this->getWeeklyData(),
            'monthly' => $this->getMonthlyData(),
            'yearly' => $this->getYearlyData(),
            default => $this->getDailyData(),
        };
    }

    /**
     * Today's stock entries
     */
    protected function getDailyData(): array
    {
        $start = now()->startOfDay();
        $end = now()->endOfDay();

        return $this->getStatusData($start, $end);
    }

    /**
     * Current week's stock entries
     */
    protected function getWeeklyData(): array
    {
        $start = now()->startOfWeek();
        $end = now()->endOfWeek();

        return $this->getStatusData($start, $end);
    }

    /**
     * Current month's stock entries
     */
    protected function getMonthlyData(): array
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();

        return $this->getStatusData($start, $end);
    }

    /**
     * Current year's stock entries
     */
    protected function getYearlyData(): array
    {
        $start = now()->startOfYear();
        $end = now()->endOfYear();

        return $this->getStatusData($start, $end);
    }

    /**
     * Get stock entry status distribution
     */
    protected function getStatusData($start, $end): array
    {
        $statuses = StockEntry::query()
            ->whereBetween('entry_date', [
                $start->toDateString(),
                $end->toDateString(),
            ])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $colors = $statuses->keys()
            ->map(fn (string $status) => match ($status) {
                'draft' => '#D97706',     // Deep Amber
                'posted' => '#15803D',    // Deep Green
                'cancelled' => '#B91C1C', // Deep Red
                default => '#475569',     // Deep Slate
            })
            ->values()
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Stock Entries',
                    'data' => $statuses->values()->toArray(),
                    'backgroundColor' => $colors,
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],

            'labels' => $statuses
                ->keys()
                ->map(fn (string $status) => str($status)
                    ->replace('_', ' ')
                    ->title()
                    ->toString())
                ->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}