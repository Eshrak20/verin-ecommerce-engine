<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;

class ProductCreationChart extends ChartWidget
{
    protected ?string $heading = '📦 Product Creation';

    protected ?string $description = 'Product creation report';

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
     * Last 7 days
     */
    protected function getDailyData(): array
    {
        $start = now()->subDays(6)->startOfDay();
        $end = now()->endOfDay();

        $products = Product::query()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'date');

        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);

            $labels[] = $date->format('D');

            $data[] = $products->get(
                $date->format('Y-m-d'),
                0
            );
        }

        return $this->buildChartData($labels, $data);
    }

    /**
     * Last 4 weeks
     */
    protected function getWeeklyData(): array
    {
        $start = now()->subWeeks(3)->startOfWeek();
        $end = now()->endOfWeek();

        $products = Product::query()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw(
                'YEAR(created_at) as year,
                 WEEK(created_at, 1) as week,
                 COUNT(*) as total'
            )
            ->groupByRaw(
                'YEAR(created_at), WEEK(created_at, 1)'
            )
            ->get();

        $labels = [];
        $data = [];

        for ($i = 3; $i >= 0; $i--) {
            $weekStart = now()
                ->subWeeks($i)
                ->startOfWeek();

            $weekEnd = now()
                ->subWeeks($i)
                ->endOfWeek();

            $total = $products
                ->first(function ($item) use ($weekStart) {
                    return (int) $item->year === $weekStart->year
                        && (int) $item->week === $weekStart->weekOfYear;
                })
                ?->total ?? 0;

            $labels[] = $weekStart->format('d M')
                . ' - '
                . $weekEnd->format('d M');

            $data[] = $total;
        }

        return $this->buildChartData($labels, $data);
    }

    /**
     * Last 12 months
     */
    protected function getMonthlyData(): array
    {
        $start = now()
            ->subMonths(11)
            ->startOfMonth();

        $end = now()->endOfMonth();

        $products = Product::query()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw(
                'YEAR(created_at) as year,
                 MONTH(created_at) as month,
                 COUNT(*) as total'
            )
            ->groupByRaw(
                'YEAR(created_at), MONTH(created_at)'
            )
            ->get();

        $labels = [];
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);

            $total = $products
                ->first(function ($item) use ($date) {
                    return (int) $item->year === $date->year
                        && (int) $item->month === $date->month;
                })
                ?->total ?? 0;

            $labels[] = $date->format('M Y');

            $data[] = $total;
        }

        return $this->buildChartData($labels, $data);
    }

    /**
     * Last 5 years
     */
    protected function getYearlyData(): array
    {
        $startYear = now()->year - 4;
        $endYear = now()->year;

        $products = Product::query()
            ->whereBetween('created_at', [
                now()
                    ->setYear($startYear)
                    ->startOfYear(),

                now()
                    ->setYear($endYear)
                    ->endOfYear(),
            ])
            ->selectRaw(
                'YEAR(created_at) as year,
                 COUNT(*) as total'
            )
            ->groupByRaw('YEAR(created_at)')
            ->pluck('total', 'year');

        $labels = [];
        $data = [];

        for ($year = $startYear; $year <= $endYear; $year++) {
            $labels[] = (string) $year;

            $data[] = $products->get($year, 0);
        }

        return $this->buildChartData($labels, $data);
    }

    /**
     * Common chart configuration
     */
    protected function buildChartData(
        array $labels,
        array $data
    ): array {
        return [
            'datasets' => [
                [
                    'label' => 'Products',
                    'data' => $data,

                    // Deep Emerald Green
                    'backgroundColor' => '#15803D',
                    'borderColor' => '#065F46',
                    'borderWidth' => 1,
                ],
            ],

            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
