<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Agent Performance Report</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        h1 { text-align: center; color: #541A1A; font-size: 18px; margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #541A1A; color: white; padding: 8px; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; }
        th, td { border: 1px solid #ccc; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h1>Agent Performance Report</h1>
    <p style="text-align:center;color:#666;">Year: {{ $year }}</p>
    <table>
        <thead>
            <tr>
                <th>Agent</th>
                <th class="text-right">Deals Closed</th>
                <th class="text-right">Revenue (TZS)</th>
                <th class="text-right">Leads</th>
                <th class="text-right">Conversion Rate</th>
                <th class="text-right">Avg Deal Value</th>
            </tr>
        </thead>
        <tbody>
            @foreach($report as $a)
            <tr>
                <td>{{ $a['agent'] }}</td>
                <td class="text-right">{{ $a['deals_closed'] }}</td>
                <td class="text-right">{{ number_format($a['total_revenue'], 2) }}</td>
                <td class="text-right">{{ $a['leads_assigned'] }}</td>
                <td class="text-right">{{ $a['conversion_rate'] }}%</td>
                <td class="text-right">{{ number_format($a['avg_deal_value'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
