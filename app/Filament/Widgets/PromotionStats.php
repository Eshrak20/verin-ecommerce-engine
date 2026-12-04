<?php

namespace App\Filament\Widgets;

use App\Models\FlashSale;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PromotionStats extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    protected function getPollingInterval(): ?string
    {
        return '1s';
    }

    protected function getStats(): array
    {
        $now = now();

        $activeFlashSalesQuery = FlashSale::query()
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now);

        $activeFlashSales = (clone $activeFlashSalesQuery)->count();

        $flashSales = (clone $activeFlashSalesQuery)
            ->orderBy('ends_at')
            ->limit(2)
            ->get();

        $stats = [
            Stat::make(
                '⚡ Active Flash Sales',
                $activeFlashSales
            )
                ->description('Currently running')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('danger'),
        ];

        foreach ($flashSales as $flashSale) {
            $remainingSeconds = max(
                0,
                now()->diffInSeconds($flashSale->ends_at, false)
            );

            $stats[] = Stat::make(
                '🔥 ' . $flashSale->name,
                $this->formatRemainingTime($remainingSeconds)
            )
                ->description('Ends in')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning');
        }

        return $stats;
    }

    protected function formatRemainingTime(int $seconds): string
    {
        $days = intdiv($seconds, 86400);
        $hours = intdiv($seconds % 86400, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $seconds = $seconds % 60;

        if ($days > 0) {
            return sprintf(
                '%02dd %02dh %02dm %02ds',
                $days,
                $hours,
                $minutes,
                $seconds
            );
        }

        return sprintf(
            '%02dh %02dm %02ds',
            $hours,
            $minutes,
            $seconds
        );
    }
}