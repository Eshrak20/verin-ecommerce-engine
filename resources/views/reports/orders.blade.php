<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Operations Report</title>
    <style>
        {!! $pdfCss !!}

        .grid { margin: 12px 0; }
        .grid td, .grid th { border: 1px solid #d1d5db; text-align: left; }
        .metric-value { color: #111827; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Order Operations Report</h1>
    <div class="pdf-muted">Period: {{ $report['from']->format('d M Y') }} — {{ $report['to']->format('d M Y') }} · {{ $days }} days</div>
    <h2>Summary</h2>
    <table class="grid pdf-table">
        <tr><th>Metric</th><th>Value</th></tr>
        <tr><td>Total orders</td><td class="metric-value">{{ $report['order_count'] }}</td></tr>
        <tr><td>Revenue excluding cancelled/refunded</td><td class="metric-value">BDT {{ number_format($report['revenue'], 2) }}</td></tr>
        <tr><td>Average order value</td><td class="metric-value">BDT {{ number_format($report['average_order_value'], 2) }}</td></tr>
        <tr><td>Orders needing review</td><td class="metric-value">{{ $report['pending_count'] }} ({{ $report['fraud_review_count'] }} fraud reviews)</td></tr>
        <tr><td>Courier booking queue</td><td class="metric-value">{{ $report['courier_queue_count'] }}</td></tr>
        <tr><td>Cancelled orders</td><td>{{ $report['cancelled_count'] }}</td></tr>
        <tr><td>Fraud API calls / success / failure</td><td>{{ $report['fraud_api_calls'] }} / {{ $report['fraud_api_successes'] }} / {{ $report['fraud_api_failures'] }}</td></tr>
        <tr><td>Courier API calls / success / failure</td><td>{{ $report['courier_api_calls'] }} / {{ $report['courier_api_successes'] }} / {{ $report['courier_api_failures'] }}</td></tr>
    </table>
    <h2>Orders by status</h2>
    <table class="grid pdf-table">
        @foreach ($report['status_counts'] as $status => $total)
            <tr><td>{{ str($status)->headline() }}</td><td>{{ $total }}</td></tr>
        @endforeach
    </table>
    <h2>Cancellation reasons</h2>
    <table class="grid pdf-table">
        @forelse ($report['cancellation_reasons'] as $reason => $total)
            <tr><td>{{ $reason }}</td><td>{{ $total }}</td></tr>
        @empty
            <tr><td colspan="2">No recorded cancellation reasons.</td></tr>
        @endforelse
    </table>
</body>
</html>
