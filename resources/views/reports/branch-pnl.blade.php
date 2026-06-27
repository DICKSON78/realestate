<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Branch P&L Report</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        h1 { text-align: center; color: #541A1A; font-size: 18px; margin-bottom: 5px; }
        h2 { color: #541A1A; font-size: 14px; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 10px; }
        th { background: #541A1A; color: white; padding: 6px 8px; text-align: left; }
        td { padding: 4px 8px; border-bottom: 1px solid #ddd; }
        th, td { border: 1px solid #ccc; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background: #fdf2f2; }
        .profit { color: green; }
        .loss { color: red; }
    </style>
</head>
<body>
    <h1>Branch Profit & Loss Report</h1>
    <p style="text-align:center;color:#666;">Year: {{ $year }}</p>
    @foreach($report as $branch)
        <h2>{{ $branch['branch'] }}</h2>
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th class="text-right">Revenue (TZS)</th>
                    <th class="text-right">Expenses (TZS)</th>
                    <th class="text-right">Profit (TZS)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($branch['monthly'] as $m)
                <tr>
                    <td>{{ $m['month'] }}</td>
                    <td class="text-right">{{ number_format($m['revenue'], 2) }}</td>
                    <td class="text-right">{{ number_format($m['expenses'], 2) }}</td>
                    <td class="text-right {{ $m['profit'] >= 0 ? 'profit' : 'loss' }}">{{ number_format($m['profit'], 2) }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td><strong>Total</strong></td>
                    <td class="text-right">{{ number_format($branch['totals']['revenue'], 2) }}</td>
                    <td class="text-right">{{ number_format($branch['totals']['expenses'], 2) }}</td>
                    <td class="text-right {{ $branch['totals']['profit'] >= 0 ? 'profit' : 'loss' }}">{{ number_format($branch['totals']['profit'], 2) }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach
</body>
</html>
