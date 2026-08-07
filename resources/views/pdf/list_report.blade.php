<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>{{ $title }}</title>
<style>
    @page { margin: 10mm 8mm 15mm; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 7pt; color: #333; line-height: 1.4; margin: 0; padding: 0; }

    .header {
        border-top: 2.5pt solid #00225f;
        border-bottom: 2.5pt solid #d71a20;
        padding: 8px 0 6px;
        margin-bottom: 12px;
    }
    .header h1 { font-size: 12pt; font-weight: 700; color: #00225f; margin: 0; text-transform: uppercase; text-align: center; }
    .header .subtitle { font-size: 7pt; color: #666; text-align: center; margin: 2px 0 0; }
    .header .date { font-size: 6pt; color: #999; text-align: center; margin: 2px 0 0; }

    .data-table { width: 100%; border-collapse: collapse; margin: 0; }
    .data-table th {
        background: #F5F5F5;
        color: #333;
        font-weight: 700;
        font-size: 6.5pt;
        padding: 4px 6px;
        text-align: left;
        border: 0.5pt solid #666;
        text-transform: uppercase;
    }
    .data-table td {
        padding: 3px 6px;
        border: 0.5pt solid #666;
        font-size: 7pt;
    }
    .data-table .text-right { text-align: right; }
    .data-table .text-center { text-align: center; }
    .data-table .total-row td { font-weight: 700; background: #f9f9f9; border-top: 1.5pt solid #666; }

    .footer {
        position: fixed;
        bottom: 8px;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 6pt;
        color: #999;
    }
</style>
</head>
<body>

<div class="header">
    <h1>{{ $title }}</h1>
    <p class="subtitle">Real Estate Management System</p>
    <p class="date">Generated: {{ now()->format('d M Y') }}</p>
</div>

<table class="data-table">
    <thead>
        <tr>
            @foreach($columns as $col)
            <th>{{ $col }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $row)
        <tr>
            @foreach($row as $cell)
            <td>{!! $cell !!}</td>
            @endforeach
        </tr>
        @endforeach
        @if(count($rows) === 0)
        <tr><td colspan="{{ count($columns) }}" style="text-align:center;padding:20px;color:#999;">No data found</td></tr>
        @endif
    </tbody>
</table>

@if(isset($totals))
<table class="data-table" style="margin-top:4px;">
    <tr class="total-row">
        @foreach($totals as $cell)
        <td>{!! $cell !!}</td>
        @endforeach
    </tr>
</table>
@endif

<div class="footer">Global Grid Surveyor Limited (GGS) — Generated {{ now()->format('d M Y H:i') }}</div>
</body>
</html>
