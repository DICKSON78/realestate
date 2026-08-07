<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Payment Receipt</title>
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

    h3 { font-size: 8pt; color: #039be5; margin: 10px 0 4px; padding-bottom: 2px; border-bottom: 1pt solid #039be5; }

    .info-table { width: 100%; border-collapse: collapse; margin: 4px 0; }
    .info-table td { padding: 2px 6px; font-size: 7pt; vertical-align: top; }
    .info-table td:first-child { font-weight: 700; color: #555; width: 140px; }

    .data-table { width: 100%; border-collapse: collapse; margin: 4px 0; }
    .data-table th { background: #F5F5F5; color: #333; font-weight: 700; font-size: 6.5pt; padding: 4px 6px; text-align: left; border: 0.5pt solid #666; text-transform: uppercase; }
    .data-table td { padding: 3px 6px; border: 0.5pt solid #666; font-size: 7pt; }
    .data-table .text-right { text-align: right; }

    .receipt-box { border: 1.5pt solid #00225f; padding: 12px; margin: 12px 0; text-align: center; }
    .receipt-box .amount { font-size: 16pt; font-weight: 700; color: #00225f; margin: 6px 0; }
    .receipt-box .status { display: inline-block; padding: 3px 10px; background: #e8f5e9; color: #2e7d32; font-weight: 700; font-size: 8pt; border-radius: 3px; text-transform: uppercase; }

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
    <h1>Payment Receipt</h1>
    <p class="subtitle">{{ $payment->reference_number ?? '#' . $payment->id }}</p>
    <p class="date">{{ $payment->payment_date?->format('d M Y') ?? now()->format('d M Y') }}</p>
</div>

<div class="receipt-box">
    <p style="margin:0;font-size:7pt;color:#666;">Amount Paid</p>
    <p class="amount">TSh {{ number_format($payment->amount, 2) }}</p>
    <p style="margin:0;font-size:7pt;color:#666;">{{ $payment->payment_method ? ucfirst(str_replace('_', ' ', $payment->payment_method)) : 'N/A' }}</p>
</div>

<h3>Payment Details</h3>
<table class="info-table">
    <tr><td>Reference No:</td><td>{{ $payment->reference_number ?? '#' . $payment->id }}</td></tr>
    <tr><td>Payment Date:</td><td>{{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}</td></tr>
    <tr><td>Method:</td><td>{{ $payment->payment_method ? ucfirst(str_replace('_', ' ', $payment->payment_method)) : 'N/A' }}</td></tr>
    <tr><td>Status:</td><td>{{ ucfirst($payment->status) }}</td></tr>
</table>

<h3>Contract Details</h3>
<table class="info-table">
    <tr><td>Contract No:</td><td>{{ $payment->contract?->contract_number ?? 'N/A' }}</td></tr>
    <tr><td>Property:</td><td>{{ $payment->contract?->property?->name ?? 'N/A' }}</td></tr>
    <tr><td>Total Amount:</td><td>TSh {{ number_format($payment->contract?->total_amount ?? 0, 2) }}</td></tr>
</table>

<h3>Client Details</h3>
<table class="info-table">
    <tr><td>Name:</td><td>{{ $payment->contract?->client?->full_name ?? 'N/A' }}</td></tr>
    <tr><td>Email:</td><td>{{ $payment->contract?->client?->email ?? 'N/A' }}</td></tr>
    <tr><td>Phone:</td><td>{{ $payment->contract?->client?->phone ?? 'N/A' }}</td></tr>
</table>

<div class="footer">Global Grid Surveyor Limited (GGS) — Generated {{ now()->format('d M Y H:i') }}</div>
</body>
</html>
