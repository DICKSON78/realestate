<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Contract {{ $contract->contract_number }}</title>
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

    h3 { font-size: 8pt; color: #039be5; margin: 10px 0 4px; padding-bottom: 2px; border-bottom: 1pt solid #039be5; }
    .section { margin-bottom: 8px; }
    .info-table { width: 100%; border-collapse: collapse; margin: 4px 0; }
    .info-table td { padding: 2px 6px; font-size: 7pt; vertical-align: top; }
    .info-table td:first-child { font-weight: 700; color: #555; width: 140px; }

    .data-table { width: 100%; border-collapse: collapse; margin: 4px 0; }
    .data-table th { background: #F5F5F5; color: #333; font-weight: 700; font-size: 6.5pt; padding: 4px 6px; text-align: left; border: 0.5pt solid #666; text-transform: uppercase; }
    .data-table td { padding: 3px 6px; border: 0.5pt solid #666; font-size: 7pt; }
    .data-table .text-right { text-align: right; }
    .data-table .text-center { text-align: center; }

    .footer {
        position: fixed;
        bottom: 8px;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 6pt;
        color: #999;
    }
    .signature-area { margin-top: 20px; }
    .signature-area table { width: 100%; }
    .signature-area td { width: 50%; padding: 10px; text-align: center; font-size: 7pt; }
    .signature-area .line { border-top: 1pt solid #333; margin-top: 30px; padding-top: 4px; }
</style>
</head>
<body>

<div class="header">
    <h1>Contract Agreement</h1>
    <p class="subtitle">{{ $contract->contract_number }} &middot; Real Estate Management System</p>
</div>

<h3>Contract Information</h3>
<table class="info-table">
    <tr><td>Contract No:</td><td>{{ $contract->contract_number }}</td></tr>
    <tr><td>Status:</td><td>{{ ucfirst($contract->status) }}</td></tr>
    <tr><td>Start Date:</td><td>{{ $contract->start_date->format('d M Y') }}</td></tr>
    <tr><td>End Date:</td><td>{{ $contract->end_date ? $contract->end_date->format('d M Y') : 'N/A' }}</td></tr>
    <tr><td>Type:</td><td>{{ ucfirst($contract->type) }}</td></tr>
</table>

<h3>Property / Plot Details</h3>
@php($plots = $contract->plots->isNotEmpty() ? $contract->plots : collect($contract->property ? [$contract->property] : []))
@if($plots->count())
<table class="data-table">
    <thead>
        <tr>
            <th>Plot No</th>
            <th>Area (SQM)</th>
            <th class="text-right">Price / Sqm</th>
            <th class="text-right">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($plots as $p)
        <tr>
            <td>{{ $p->plot_number ?? $p->name }}</td>
            <td>{{ number_format($p->pivot->area_sqm ?? $p->size ?? 0, 2) }}</td>
            <td class="text-right">{{ $p->pivot->price_per_sqm ?? $p->price_per_sqm ? number_format($p->pivot->price_per_sqm ?? $p->price_per_sqm, 2) : 'Zawadi' }}</td>
            <td class="text-right">{{ ($p->pivot->is_gift ?? $p->is_gift) ? 'Zawadi' : number_format($p->pivot->subtotal ?? $p->price ?? 0, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<table class="info-table">
    <tr><td>Name:</td><td>{{ $contract->property?->name ?? 'N/A' }}</td></tr>
    <tr><td>Location:</td><td>{{ $contract->property?->region ?? '' }}{{ $contract->property?->district ? ', ' . $contract->property->district : '' }}</td></tr>
    <tr><td>Price:</td><td>TSh {{ number_format($contract->property?->price ?? 0, 2) }}</td></tr>
</table>
@endif

<h3>Client Details</h3>
<table class="info-table">
    <tr><td>Name:</td><td>{{ $contract->client?->full_name ?? 'N/A' }}</td></tr>
    <tr><td>Email:</td><td>{{ $contract->client?->email ?? 'N/A' }}</td></tr>
    <tr><td>Phone:</td><td>{{ $contract->client?->phone ?? 'N/A' }}</td></tr>
</table>

<h3>Financial Summary</h3>
<table class="data-table">
    <thead>
        <tr><th>Item</th><th class="text-right">Amount (TSh)</th></tr>
    </thead>
    <tbody>
        <tr><td>Total Amount</td><td class="text-right">{{ number_format($contract->total_amount, 2) }}</td></tr>
        <tr><td>Deposit Amount</td><td class="text-right">{{ number_format($contract->deposit_amount ?? 0, 2) }}</td></tr>
        <tr><td>Total Paid</td><td class="text-right">{{ number_format($contract->total_paid, 2) }}</td></tr>
        <tr><td>Balance</td><td class="text-right">{{ number_format($contract->balance, 2) }}</td></tr>
    </tbody>
</table>

@if($contract->installmentPlan)
<h3>Installment Plan</h3>
<table class="info-table">
    <tr><td>Down Payment:</td><td>TSh {{ number_format($contract->installmentPlan->down_payment, 2) }}</td></tr>
    <tr><td>Installments:</td><td>{{ $contract->installmentPlan->number_of_installments }} x TSh {{ number_format($contract->installmentPlan->installment_amount, 2) }}</td></tr>
    <tr><td>Frequency:</td><td>{{ ucfirst(str_replace('_', ' ', $contract->installmentPlan->frequency)) }}</td></tr>
</table>

<table class="data-table">
    <thead>
        <tr><th>#</th><th>Due Date</th><th class="text-right">Amount</th><th class="text-right">Paid</th><th>Status</th></tr>
    </thead>
    <tbody>
        @foreach($contract->installmentPlan->installments as $inst)
        <tr>
            <td>{{ $inst->installment_number }}</td>
            <td>{{ $inst->due_date->format('d M Y') }}</td>
            <td class="text-right">{{ number_format($inst->amount, 2) }}</td>
            <td class="text-right">{{ number_format($inst->paid_amount, 2) }}</td>
            <td>{{ ucfirst($inst->status) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

<div class="signature-area">
    <table>
        <tr>
            <td>
                <div class="line">Client Signature</div>
                <p style="margin-top:4px;">{{ $contract->client?->full_name ?? '' }}</p>
            </td>
            <td>
                <div class="line">Owner Signature</div>
                <p style="margin-top:4px;">{{ $contract->property?->owner_name ?? '' }}</p>
            </td>
        </tr>
    </table>
</div>

<div class="footer">Global Grid Surveyor Limited (GGS) — Generated {{ now()->format('d M Y H:i') }}</div>
</body>
</html>
