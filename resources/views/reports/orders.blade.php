<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Operations Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 11px; }
        h1 { color: #92400e; margin-bottom: 4px; }
        h2 { color: #374151; border-bottom: 1px solid #d1d5db; padding-bottom: 4px; }
        .muted { color: #6b7280; }
        .grid { width: 100%; border-collapse: collapse; margin: 12px 0; }
        .grid td, .grid th { border: 1px solid #d1d5db; padding: 7px; text-align: left; }
        .grid th { background: #fef3c7; }
    </style>
</head>
<body>
    <h1>Order Operations Report</h1>
    <div class="muted">Period: {{ $report['from']->format('d M Y') }} — {{ $report['to']->format('d M Y') }}</div>
    <h2>Summary</h2>
    <table class="grid">
        <tr><th>Metric</th><th>Value</th></tr>
        <tr><td>Total orders</td><td>{{ $report['order_count'] }}</td></tr>
        <tr><td>Revenue excluding cancelled/refunded</td><td>BDT {{ number_format($report['revenue'], 2) }}</td></tr>
        <tr><td>Cancelled orders</td><td>{{ $report['cancelled_count'] }}</td></tr>
        <tr><td>Fraud API calls / success / failure</td><td>{{ $report['fraud_api_calls'] }} / {{ $report['fraud_api_successes'] }} / {{ $report['fraud_api_failures'] }}</td></tr>
        <tr><td>Courier API calls / success / failure</td><td>{{ $report['courier_api_calls'] }} / {{ $report['courier_api_successes'] }} / {{ $report['courier_api_failures'] }}</td></tr>
    </table>
    <h2>Orders by status</h2>
    <table class="grid">
        @foreach ($report['status_counts'] as $status => $total)
            <tr><td>{{ str($status)->headline() }}</td><td>{{ $total }}</td></tr>
        @endforeach
    </table>
    <h2>Cancellation reasons</h2>
    <table class="grid">
        @forelse ($report['cancellation_reasons'] as $reason => $total)
            <tr><td>{{ $reason }}</td><td>{{ $total }}</td></tr>
        @empty
            <tr><td colspan="2">No recorded cancellation reasons.</td></tr>
        @endforelse
    </table>
</body>
</html>
