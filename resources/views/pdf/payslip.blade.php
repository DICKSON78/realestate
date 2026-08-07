<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Payslip - {{ $payroll->period }}</title>
<style>
    @page { margin: 10mm 8mm 15mm; }
    body { font-family: 'Poppins', sans-serif; font-size: 7pt; color: #333; line-height: 1.4; margin: 0; padding: 0; }

    /* ── Letterhead (company details + QR) ── */
    .letterhead { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
    .letterhead td { vertical-align: top; }
    .lh-left { width: 82%; }
    .lh-right { width: 18%; text-align: right; }
    .company-name { font-size: 14pt; font-weight: 700; color: #00225f; }
    .company-tagline { font-size: 7pt; color: #666; margin-top: 1px; }
    .company-contact { font-size: 6.5pt; color: #555; margin-top: 4px; line-height: 1.5; }
    .qr-box { display: inline-block; border: 1pt solid #00225f; border-radius: 3px; padding: 3px; background: #fff; }
    .qr-box img { width: 64px; height: 64px; display: block; }

    /* ── Title band (matches contract/receipt/ticket) ── */
    .header {
        border-top: 2.5pt solid #00225f;
        border-bottom: 2.5pt solid #d71a20;
        padding: 6px 0 5px;
        margin-bottom: 12px;
    }
    .header h1 { font-size: 12pt; font-weight: 700; color: #00225f; margin: 0; text-transform: uppercase; text-align: center; letter-spacing: 2px; }
    .header .subtitle { font-size: 6.5pt; color: #666; text-align: center; margin: 2px 0 0; }

    /* ── Section headings (matches existing PDFs) ── */
    h3 { font-size: 8pt; color: #039be5; margin: 10px 0 4px; padding-bottom: 2px; border-bottom: 1pt solid #039be5; }

    .section { margin-bottom: 8px; }
    .info-table { width: 100%; border-collapse: collapse; margin: 4px 0; }
    .info-table td { padding: 2px 6px; font-size: 7pt; vertical-align: top; }
    .info-table td:first-child { font-weight: 700; color: #555; width: 130px; }

    .data-table { width: 100%; border-collapse: collapse; margin: 4px 0; }
    .data-table th { background: #F5F5F5; color: #333; font-weight: 700; font-size: 6.5pt; padding: 4px 6px; text-align: left; border: 0.5pt solid #666; text-transform: uppercase; }
    .data-table td { padding: 3px 6px; border: 0.5pt solid #666; font-size: 7pt; }
    .data-table .text-right { text-align: right; }
    .data-table tr.total td { font-weight: 700; background: #f2f5fa; border-top: 1.5pt solid #00225f; }

    /* ── Side-by-side earnings/deductions ── */
    .ledger { width: 100%; border-collapse: collapse; }
    .ledger td { width: 50%; vertical-align: top; }
    .ledger td.left { padding-right: 6px; }
    .ledger td.right { padding-left: 6px; }

    /* ── Net pay box (matches receipt-box) ── */
    .netpay-box { border: 1.5pt solid #00225f; padding: 10px 14px; margin: 12px 0; text-align: center; background: #fafafa; }
    .netpay-box .net-label { margin: 0; font-size: 6.5pt; color: #999; text-transform: uppercase; }
    .netpay-box .net-amount { font-size: 16pt; font-weight: 700; color: #00225f; margin: 4px 0; }
    .netpay-box .net-meta { margin: 0; font-size: 6.5pt; color: #666; }

    /* ── Employer contributions ── */
    .employer { width: 100%; border-collapse: collapse; margin: 4px 0; }
    .employer th { background: #F5F5F5; color: #333; font-weight: 700; font-size: 6.5pt; padding: 4px 6px; border: 0.5pt solid #666; text-transform: uppercase; }
    .employer td { padding: 3px 6px; border: 0.5pt solid #666; font-size: 7pt; }
    .employer .text-right { text-align: right; }
    .employer tr.total td { font-weight: 700; background: #f2f5fa; border-top: 1.5pt solid #00225f; }

    /* ── Signatures ── */
    .signature-area { margin-top: 22px; }
    .signature-area table { width: 100%; }
    .signature-area td { width: 33%; padding: 6px; text-align: center; font-size: 7pt; }
    .signature-area .line { border-top: 1pt solid #333; margin-top: 26px; padding-top: 4px; }

    .verify { margin-top: 12px; text-align: center; font-size: 6pt; color: #999; }
    .footer { position: fixed; bottom: 8px; left: 0; right: 0; text-align: center; font-size: 6pt; color: #999; }
</style>
</head>
<body>

{{-- Letterhead: company details + QR --}}
<table class="letterhead">
    <tr>
        <td class="lh-left">
            <div class="company-name">{{ config('company.name') }}</div>
            <div class="company-tagline">{{ config('company.tagline') }}</div>
            <div class="company-contact">
                {{ config('company.address') }}, {{ config('company.city') }} &nbsp;|&nbsp; Phone: {{ config('company.phone') }} &nbsp;|&nbsp; Email: {{ config('company.email') }}<br>
                TIN: {{ config('company.tin') }} &nbsp;|&nbsp; VRN: {{ config('company.vrn') }}
            </div>
        </td>
        <td class="lh-right">
            @if($qrCode)
            <div class="qr-box"><img src="{{ $qrCode }}" alt="QR"></div>
            @endif
        </td>
    </tr>
</table>

{{-- Title band --}}
<div class="header">
    <h1>Payslip</h1>
    <p class="subtitle">Pay Period: {{ $payroll->period }} &middot; Payslip No: {{ $payroll->payslip_number ?? '-' }} &middot; Issued: {{ now()->format('d M Y') }}</p>
</div>

{{-- Employee & payment details --}}
<div class="section">
    <table style="width:100%"><tr>
        <td style="width:50%;padding-right:6px;">
            <h3>Employee Details</h3>
            <table class="info-table">
                <tr><td>Name:</td><td>{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</td></tr>
                <tr><td>Employee No:</td><td>{{ $payroll->employee->employee_number ?? '-' }}</td></tr>
                <tr><td>Department:</td><td>{{ $payroll->employee->department ?? '-' }}</td></tr>
                <tr><td>Position:</td><td>{{ $payroll->employee->position ?? '-' }}</td></tr>
                @if($payroll->employee->nssf_number)
                <tr><td>NSSF Number:</td><td>{{ $payroll->employee->nssf_number }}</td></tr>
                @endif
                @if($payroll->employee->nhif_number)
                <tr><td>NHIF Number:</td><td>{{ $payroll->employee->nhif_number }}</td></tr>
                @endif
                @if($payroll->employee->tin)
                <tr><td>TIN:</td><td>{{ $payroll->employee->tin }}</td></tr>
                @endif
            </table>
        </td>
        <td style="width:50%;padding-left:6px;">
            <h3>Payment Details</h3>
            <table class="info-table">
                <tr><td>Status:</td><td>{{ ucfirst($payroll->status) }}</td></tr>
                <tr><td>Pay Period:</td><td>{{ $payroll->period }}</td></tr>
                <tr><td>Paid Date:</td><td>{{ $payroll->paid_at ? $payroll->paid_at->format('d M Y') : '-' }}</td></tr>
                <tr><td>Payment Method:</td><td>{{ $payroll->payment_method ?? 'Bank Transfer' }}</td></tr>
                <tr><td>Reference:</td><td>{{ $payroll->payment_reference ?? '-' }}</td></tr>
                <tr><td>Bank:</td><td>{{ $payroll->employee->bank_name ?? '-' }}</td></tr>
                <tr><td>Account:</td><td>{{ $payroll->employee->bank_account_number ?? '-' }}</td></tr>
            </table>
        </td>
    </tr></table>
</div>

{{-- Earnings & deductions side by side --}}
<div class="section">
    <table class="ledger"><tr>
        <td class="left">
            <h3>Earnings</h3>
            <table class="data-table">
                <thead><tr><th>Description</th><th class="text-right">Amount (TZS)</th></tr></thead>
                <tbody>
                    <tr><td>Basic Salary</td><td class="text-right">{{ number_format($payroll->basic_salary, 2) }}</td></tr>
                    <tr><td>Housing Allowance</td><td class="text-right">{{ number_format($payroll->housing_allowance, 2) }}</td></tr>
                    <tr><td>Transport Allowance</td><td class="text-right">{{ number_format($payroll->transport_allowance, 2) }}</td></tr>
                    <tr><td>Medical Allowance</td><td class="text-right">{{ number_format($payroll->medical_allowance, 2) }}</td></tr>
                    <tr><td>Meal Allowance</td><td class="text-right">{{ number_format($payroll->meal_allowance, 2) }}</td></tr>
                    @if($payroll->other_allowances > 0)
                    <tr><td>Other Allowances</td><td class="text-right">{{ number_format($payroll->other_allowances, 2) }}</td></tr>
                    @endif
                    @if($payroll->overtime_pay > 0)
                    <tr><td>Overtime ({{ $payroll->overtime_hours }}h @ {{ number_format($payroll->overtime_rate, 2) }})</td><td class="text-right">{{ number_format($payroll->overtime_pay, 2) }}</td></tr>
                    @endif
                    @if($payroll->bonus > 0)
                    <tr><td>Bonus</td><td class="text-right">{{ number_format($payroll->bonus, 2) }}</td></tr>
                    @endif
                    @if($payroll->commission > 0)
                    <tr><td>Commission</td><td class="text-right">{{ number_format($payroll->commission, 2) }}</td></tr>
                    @endif
                    <tr class="total"><td>Gross Pay</td><td class="text-right">{{ number_format($payroll->gross_pay, 2) }}</td></tr>
                </tbody>
            </table>
        </td>
        <td class="right">
            <h3>Deductions</h3>
            <table class="data-table">
                <thead><tr><th>Description</th><th class="text-right">Amount (TZS)</th></tr></thead>
                <tbody>
                    <tr><td>NSSF (Employee 10%)</td><td class="text-right">{{ number_format($payroll->nssf_employee, 2) }}</td></tr>
                    <tr><td>NHIF</td><td class="text-right">{{ number_format($payroll->nhif, 2) }}</td></tr>
                    <tr><td>PAYE Tax</td><td class="text-right">{{ number_format($payroll->paye_tax, 2) }}</td></tr>
                    @if($payroll->wht_tax > 0)
                    <tr><td>WHT (Allowances)</td><td class="text-right">{{ number_format($payroll->wht_tax, 2) }}</td></tr>
                    @endif
                    @if($payroll->salary_advance > 0)
                    <tr><td>Salary Advance</td><td class="text-right">{{ number_format($payroll->salary_advance, 2) }}</td></tr>
                    @endif
                    @if($payroll->loan_deduction > 0)
                    <tr><td>Loan Installment</td><td class="text-right">{{ number_format($payroll->loan_deduction, 2) }}</td></tr>
                    @endif
                    @if($payroll->other_deductions > 0)
                    <tr><td>Other Deductions</td><td class="text-right">{{ number_format($payroll->other_deductions, 2) }}</td></tr>
                    @endif
                    <tr class="total"><td>Total Deductions</td><td class="text-right">{{ number_format($payroll->total_deductions, 2) }}</td></tr>
                </tbody>
            </table>
        </td>
    </tr></table>
</div>

{{-- Net pay box --}}
<div class="netpay-box">
    <p class="net-label">Net Pay</p>
    <p class="net-amount">TZS {{ number_format($payroll->net_pay, 2) }}</p>
    <p class="net-meta">Gross: {{ number_format($payroll->gross_pay, 2) }} &middot; Deductions: {{ number_format($payroll->total_deductions, 2) }} &middot; Take Home: {{ $payroll->gross_pay > 0 ? number_format(($payroll->net_pay / $payroll->gross_pay) * 100, 1) : '0.0' }}%</p>
</div>

{{-- Employer contributions --}}
@if($payroll->sdl > 0 || $payroll->wcf > 0 || $payroll->nssf_employer > 0)
<div class="section">
    <h3>Employer Contributions <span style="color:#999;font-weight:400;">(Paid by Employer)</span></h3>
    <table class="employer">
        <thead>
            <tr>
                <th>Contribution</th>
                <th class="text-right">Amount (TZS)</th>
                <th>Contribution</th>
                <th class="text-right">Amount (TZS)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>NSSF (Employer 10%)</td>
                <td class="text-right">{{ number_format($payroll->nssf_employer, 2) }}</td>
                <td>SDL (4%)</td>
                <td class="text-right">{{ number_format($payroll->sdl, 2) }}</td>
            </tr>
            <tr>
                <td>WCF (1%)</td>
                <td class="text-right">{{ number_format($payroll->wcf, 2) }}</td>
                <td>&nbsp;</td>
                <td class="text-right">&nbsp;</td>
            </tr>
            <tr class="total">
                <td colspan="2">Total Employer Cost</td>
                <td colspan="2" class="text-right">{{ number_format($payroll->employer_cost, 2) }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endif

{{-- Signatures --}}
<div class="signature-area">
    <table>
        <tr>
            <td><div class="line">Prepared By</div></td>
            <td><div class="line">Approved By</div></td>
            <td><div class="line">Employee Signature</div></td>
        </tr>
    </table>
</div>

<div class="verify">
    Verify this payslip by scanning the QR code. Payslip No: {{ $payroll->payslip_number ?? '-' }} &middot; Period: {{ $payroll->period }} &middot; Net Pay: TZS {{ number_format($payroll->net_pay, 2) }}
</div>

<div class="footer">Global Grid Surveyor Limited (GGS) &mdash; Generated {{ now()->format('d M Y H:i') }}</div>
</body>
</html>
