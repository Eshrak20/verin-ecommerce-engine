<?php

namespace App\Services\Order;

use App\Enums\IntegrationLogStatus;
use App\Models\IntegrationLog;
use App\Models\Order;

class OrderReportService
{
    /** @return array<string, mixed> */
    public function summary(int $days = 30): array
    {
        $from = now()->subDays(max(1, $days) - 1)->startOfDay();
        $to = now()->endOfDay();
        $orders = Order::query()->whereBetween('created_at', [$from, $to]);
        $logs = IntegrationLog::query()->whereBetween('created_at', [$from, $to]);
        $revenueOrders = (clone $orders)->whereNotIn('status', ['cancelled', 'refunded']);
        $revenue = (float) (clone $revenueOrders)->sum('total_amount');

        return [
            'from' => $from,
            'to' => $to,
            'order_count' => (clone $orders)->count(),
            'revenue' => $revenue,
            'average_order_value' => $revenue / max(1, (clone $revenueOrders)->count()),
            'pending_count' => (clone $orders)->where('status', 'pending')->count(),
            'fraud_review_count' => (clone $orders)
                ->where('status', 'pending')
                ->where('fraud_check_mode', 'manual')
                ->count(),
            'courier_queue_count' => (clone $orders)
                ->where('status', 'confirmed')
                ->where('courier_booking_mode', 'manual')
                ->count(),
            'status_counts' => (clone $orders)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')->pluck('total', 'status')->all(),
            'cancelled_count' => (clone $orders)->where('status', 'cancelled')->count(),
            'cancellation_reasons' => (clone $orders)
                ->where('status', 'cancelled')
                ->whereNotNull('cancellation_reason')
                ->selectRaw('cancellation_reason, COUNT(*) as total')
                ->groupBy('cancellation_reason')->orderByDesc('total')->limit(10)
                ->pluck('total', 'cancellation_reason')->all(),
            'fraud_api_calls' => (clone $logs)->where('operation', 'check_order')->count(),
            'fraud_api_successes' => (clone $logs)->where('operation', 'check_order')
                ->where('status', IntegrationLogStatus::SUCCESS)->count(),
            'fraud_api_failures' => (clone $logs)->where('operation', 'check_order')
                ->where('status', IntegrationLogStatus::FAILED)->count(),
            'courier_api_calls' => (clone $logs)->where('operation', 'book_shipment')->count(),
            'courier_api_successes' => (clone $logs)->where('operation', 'book_shipment')
                ->where('status', IntegrationLogStatus::SUCCESS)->count(),
            'courier_api_failures' => (clone $logs)->where('operation', 'book_shipment')
                ->where('status', IntegrationLogStatus::FAILED)->count(),
        ];
    }
}
