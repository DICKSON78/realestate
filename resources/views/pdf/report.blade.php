<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>{{ $title }}</title>
<style>
    @page { margin: 10mm 8mm 15mm; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 7pt; color: #333; line-height: 1.4; margin: 0; padding: 0; }

    .header {
        border-top: 1pt solid #00225f;
        border-bottom: 1pt solid #d71a20;
        padding: 6px 0 4px;
        margin-bottom: 12px;
    }
    .header h1 { font-size: 12pt; font-weight: 700; color: #00225f; margin: 0; text-transform: uppercase; text-align: center; }
    .header .subtitle { font-size: 7pt; color: #666; text-align: center; margin: 2px 0 0; }
    .header .date { font-size: 6pt; color: #999; text-align: center; margin: 2px 0 0; }

    .summary-table { width: 100%; border-collapse: collapse; margin: 6px 0; }
    .summary-table td { padding: 4px 8px; border: 1pt solid #ddd; text-align: center; }
    .summary-table .label { font-size: 5.5pt; color: #666; text-transform: uppercase; }
    .summary-table .value { font-size: 9pt; font-weight: 700; color: #00225f; }
    .summary-table .value.negative { color: #d71a20; }

    .section-header {
        background: #039be5;
        color: #fff;
        font-weight: 700;
        font-size: 7pt;
        padding: 3px 8px;
        text-transform: uppercase;
        margin: 8px 0 0;
    }

    .data-table { width: 100%; border-collapse: collapse; margin: 0; }
    .data-table th {
        background: #F5F5F5;
        color: #333;
        font-weight: 700;
        font-size: 6.5pt;
        padding: 3px 6px;
        text-align: left;
        border: 1pt solid #666;
        text-transform: uppercase;
    }
    .data-table td {
        padding: 2px 6px;
        border: 0.5pt solid #666;
        font-size: 7pt;
    }
    .data-table .total-row td { font-weight: 700; background: #f9f9f9; border-top: 1.5pt solid #666; }
    .data-table .text-right { text-align: right; }
    .data-table .text-center { text-align: center; }
    .data-table .text-red { color: #d71a20; }

    .footer {
        position: fixed;
        bottom: 8px;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 6pt;
        color: #999;
    }

    .balance-grid { width: 100%; border-collapse: collapse; }
    .balance-grid td { vertical-align: top; padding: 0 3px; width: 50%; }
</style>
</head>
<body>

<div class="header">
    <h1>{{ $title }}</h1>
    <p class="subtitle">Real Estate Management System — Financial Report</p>
    <p class="date">Generated: {{ now()->format('d M Y') }}</p>
</div>

@if($reportType === 'pnl')
    <table class="summary-table">
        <tr>
            <td><div class="label">Total Revenue</div><div class="value">{{ number_format($data['report']['revenue']['total_revenue'], 0) }}</div></td>
            <td><div class="label">Total Expenses</div><div class="value">{{ number_format($data['report']['expenses']['total_expenses'], 0) }}</div></td>
            <td><div class="label">Net Profit</div><div class="value {{ $data['report']['net_profit'] < 0 ? 'negative' : '' }}">{{ number_format($data['report']['net_profit'], 0) }}</div></td>
            <td><div class="label">Net Margin</div><div class="value">{{ $data['report']['net_margin'] }}%</div></td>
        </tr>
    </table>

    <div class="section-header">Revenue</div>
    <table class="data-table">
        <tr><td>Payment Collections</td><td class="text-right">{{ number_format($data['report']['revenue']['payment_collections'], 0) }}</td></tr>
        <tr class="total-row"><td>Total Revenue</td><td class="text-right">{{ number_format($data['report']['revenue']['total_revenue'], 0) }}</td></tr>
    </table>

    <div class="section-header">Expenses</div>
    <table class="data-table">
        <tr><td>Operating Expenses</td><td class="text-right">{{ number_format($data['report']['expenses']['operating_expenses'], 0) }}</td></tr>
        <tr><td>Salary Expense</td><td class="text-right">{{ number_format($data['report']['expenses']['salary_expense'], 0) }}</td></tr>
        <tr><td>Commission Expense</td><td class="text-right">{{ number_format($data['report']['expenses']['commission_expense'], 0) }}</td></tr>
        <tr class="total-row"><td>Total Expenses</td><td class="text-right">{{ number_format($data['report']['expenses']['total_expenses'], 0) }}</td></tr>
    </table>

@elseif($reportType === 'balance-sheet')
    <table class="summary-table">
        <tr>
            <td><div class="label">Total Assets</div><div class="value">{{ number_format($data['report']['assets']['total_assets'], 0) }}</div></td>
            <td><div class="label">Total Liabilities</div><div class="value">{{ number_format($data['report']['liabilities']['total_liabilities'], 0) }}</div></td>
            <td><div class="label">Equity</div><div class="value">{{ number_format($data['report']['equity'], 0) }}</div></td>
        </tr>
    </table>

    <table class="balance-grid"><tr>
        <td>
            <div class="section-header">Assets</div>
            <table class="data-table">
                <tr><td>Property Holdings</td><td class="text-right">{{ number_format($data['report']['assets']['property_holdings'], 0) }}</td></tr>
                <tr><td>Cash Received</td><td class="text-right">{{ number_format($data['report']['assets']['cash_received'], 0) }}</td></tr>
                <tr><td>Accounts Receivable</td><td class="text-right">{{ number_format($data['report']['assets']['accounts_receivable'], 0) }}</td></tr>
                <tr class="total-row"><td>Total Assets</td><td class="text-right">{{ number_format($data['report']['assets']['total_assets'], 0) }}</td></tr>
            </table>
        </td>
        <td>
            <div class="section-header">Liabilities</div>
            <table class="data-table">
                <tr><td>Pending Payments</td><td class="text-right">{{ number_format($data['report']['liabilities']['pending_payments'], 0) }}</td></tr>
                <tr><td>Unpaid Payroll</td><td class="text-right">{{ number_format($data['report']['liabilities']['unpaid_payroll'], 0) }}</td></tr>
                <tr><td>Unpaid Commissions</td><td class="text-right">{{ number_format($data['report']['liabilities']['unpaid_commissions'], 0) }}</td></tr>
                <tr class="total-row"><td>Total Liabilities</td><td class="text-right">{{ number_format($data['report']['liabilities']['total_liabilities'], 0) }}</td></tr>
            </table>
        </td>
    </tr></table>

@elseif($reportType === 'trial-balance')
    <table class="summary-table">
        <tr>
            <td><div class="label">Total Debits</div><div class="value">{{ number_format($data['totals']['debit'], 0) }}</div></td>
            <td><div class="label">Total Credits</div><div class="value {{ abs($data['totals']['debit'] - $data['totals']['credit']) > 1 ? 'negative' : '' }}">{{ number_format($data['totals']['credit'], 0) }}</div></td>
        </tr>
    </table>

    <div class="section-header">Account Balances</div>
    <table class="data-table">
        <tr><th>Account</th><th>Type</th><th class="text-right">Debit</th><th class="text-right">Credit</th></tr>
        @foreach($data['accounts'] as $a)
        <tr>
            <td>{{ $a['account'] }}</td>
            <td>{{ $a['type'] }}</td>
            <td class="text-right">{{ $a['debit'] > 0 ? number_format($a['debit'], 0) : '-' }}</td>
            <td class="text-right">{{ $a['credit'] > 0 ? number_format($a['credit'], 0) : '-' }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="2">Totals</td>
            <td class="text-right">{{ number_format($data['totals']['debit'], 0) }}</td>
            <td class="text-right">{{ number_format($data['totals']['credit'], 0) }}</td>
        </tr>
    </table>

@elseif($reportType === 'cash-flow')
    <table class="summary-table">
        <tr>
            <td><div class="label">Total Inflow</div><div class="value">{{ number_format($data['totals']['inflow'], 0) }}</div></td>
            <td><div class="label">Total Outflow</div><div class="value">{{ number_format($data['totals']['outflow'], 0) }}</div></td>
            <td><div class="label">Net Cash Flow</div><div class="value {{ $data['totals']['net'] < 0 ? 'negative' : '' }}">{{ number_format($data['totals']['net'], 0) }}</div></td>
        </tr>
    </table>

    <div class="section-header">Monthly Breakdown</div>
    <table class="data-table">
        <tr><th>Month</th><th class="text-right">Inflow</th><th class="text-right">Outflow</th><th class="text-right">Net</th></tr>
        @foreach($data['monthly'] as $m)
        <tr>
            <td>{{ \Carbon\Carbon::parse($m['month'] . '-01')->format('F Y') }}</td>
            <td class="text-right">{{ number_format($m['inflow'], 0) }}</td>
            <td class="text-right">{{ number_format($m['outflow'], 0) }}</td>
            <td class="text-right {{ $m['net'] < 0 ? 'text-red' : '' }}">{{ number_format($m['net'], 0) }}</td>
        </tr>
        @endforeach
    </table>
@endif

<div class="footer">Global Grid Surveyor Limited (GGS) — Generated {{ now()->format('d M Y H:i') }}</div>
</body>
</html>
