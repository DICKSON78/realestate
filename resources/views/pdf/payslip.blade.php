<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip - {{ $payroll->period }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; font-size: 10px; color: #1f2937; padding: 24px 30px; }
        .maroon { color: #541A1A; }

        /* ── Letterhead ── */
        .letterhead { width: 100%; border-bottom: 3px solid #541A1A; padding-bottom: 12px; margin-bottom: 12px; }
        .lh-table { width: 100%; border-collapse: collapse; }
        .lh-table td { vertical-align: top; padding: 0; }
        .lh-left { width: 78%; }
        .lh-right { width: 22%; text-align: right; }
        .company-name { font-size: 20px; font-weight: bold; color: #541A1A; line-height: 1.2; }
        .company-tagline { font-size: 9px; color: #6b7280; margin-top: 2px; }
        .company-contact { font-size: 8.5px; color: #4b5563; margin-top: 6px; line-height: 1.5; }
        .company-contact b { color: #374151; }
        .qr-box { display: inline-block; border: 1px solid #e5e7eb; border-radius: 6px; padding: 4px; background: #fff; }
        .qr-box img { width: 76px; height: 76px; display: block; }

        .doc-title { text-align: center; margin: 10px 0 12px; }
        .doc-title h1 { font-size: 18px; letter-spacing: 6px; color: #541A1A; }
        .doc-title p { font-size: 9px; color: #6b7280; margin-top: 3px; }

        /* ── Section titles ── */
        .section-title { background: #541A1A; color: #fff; padding: 5px 10px; font-size: 10px; font-weight: bold; border-radius: 3px; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        .section-title span { font-weight: normal; float: right; }

        /* ── Info blocks ── */
        .info-grid { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .info-grid td { width: 50%; vertical-align: top; padding: 0; }
        .info-grid td.left { padding-right: 10px; }
        .info-grid td.right { padding-left: 10px; }
        .info-box { border: 1px solid #e5e7eb; border-radius: 6px; padding: 8px 10px; }
        .info-row { display: flex; justify-content: space-between; padding: 3px 0; border-bottom: 1px dotted #e5e7eb; font-size: 9px; }
        .info-row:last-child { border-bottom: none; }
        .info-row .label { color: #6b7280; }
        .info-row .value { font-weight: bold; color: #1f2937; text-align: right; }

        /* ── Bank strip ── */
        .bank-strip { background: #f9fafb; border: 1px solid #e5e7eb; border-left: 3px solid #541A1A; border-radius: 4px; padding: 7px 10px; margin-bottom: 14px; font-size: 9px; color: #4b5563; }
        .bank-strip b { color: #374151; }

        /* ── Earnings / Deductions side by side ── */
        .ledger { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .ledger td { width: 50%; vertical-align: top; padding: 0; }
        .ledger td.left { padding-right: 8px; }
        .ledger td.right { padding-left: 8px; }
        table.account { width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb; }
        table.account th { background: #f3f4f6; padding: 5px 8px; text-align: left; font-size: 9px; font-weight: bold; color: #374151; border-bottom: 1px solid #d1d5db; }
        table.account th:last-child { text-align: right; }
        table.account td { padding: 4px 8px; border-bottom: 1px solid #f3f4f6; font-size: 9px; }
        table.account td:last-child { text-align: right; }
        table.account tr.total td { font-weight: bold; border-top: 1.5px solid #541A1A; border-bottom: none; background: #faf5f5; padding-top: 6px; }

        /* ── Net pay banner ── */
        .netpay { width: 100%; border-collapse: collapse; margin: 14px 0; }
        .netpay td { padding: 0; }
        .netpay-left { background: #541A1A; color: #fff; border-radius: 6px 0 0 6px; padding: 10px 18px; }
        .netpay-left .lbl { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.85; }
        .netpay-left .amt { font-size: 22px; font-weight: bold; margin-top: 2px; }
        .netpay-right { background: #fef2f2; border: 1px solid #541A1A; border-left: none; border-radius: 0 6px 6px 0; padding: 10px 18px; font-size: 9px; }
        .netpay-right .row { display: flex; justify-content: space-between; padding: 2px 0; }
        .netpay-right .row b { color: #541A1A; }

        /* ── Employer contributions ── */
        .employer { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .employer td { border: 1px solid #e5e7eb; padding: 6px 10px; font-size: 9px; }
        .employer td.lbl { background: #f9fafb; color: #374151; font-weight: bold; width: 25%; }
        .employer td.val { text-align: right; width: 25%; }
        .employer td.total-lbl { background: #541A1A; color: #fff; font-weight: bold; }
        .employer td.total-val { background: #541A1A; color: #fff; font-weight: bold; text-align: right; }

        /* ── Signatures ── */
        .signatures { width: 100%; border-collapse: collapse; margin-top: 26px; }
        .signatures td { width: 33%; vertical-align: bottom; padding: 0 10px; text-align: center; }
        .signatures td:first-child { padding-left: 0; }
        .signatures td:last-child { padding-right: 0; }
        .sign-line { border-top: 1px solid #6b7280; margin-top: 26px; padding-top: 4px; font-size: 8.5px; color: #374151; }

        .footer { text-align: center; color: #9ca3af; font-size: 8px; margin-top: 18px; padding-top: 8px; border-top: 1px solid #e5e7eb; }
        .verify { font-size: 8.5px; color: #6b7280; margin-top: 6px; text-align: center; }
    </style>
</head>
<body>
    {{-- Letterhead --}}
    <div class="letterhead">
        <table class="lh-table">
            <tr>
                <td class="lh-left">
                    <div class="company-name">{{ config('company.name') }}</div>
                    <div class="company-tagline">{{ config('company.tagline') }}</div>
                    <div class="company-contact">
                        {{ config('company.address') }}, {{ config('company.city') }}<br>
                        <b>Phone:</b> {{ config('company.phone') }} &nbsp;|&nbsp; <b>Email:</b> {{ config('company.email') }}<br>
                        <b>TIN:</b> {{ config('company.tin') }} &nbsp;|&nbsp; <b>VRN:</b> {{ config('company.vrn') }}
                    </div>
                </td>
                <td class="lh-right">
                    @if($qrCode)
                    <div class="qr-box"><img src="{{ $qrCode }}" alt="QR"></div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="doc-title">
        <h1>PAYSLIP</h1>
        <p>Pay Period: {{ $payroll->period }} &nbsp;|&nbsp; Payslip No: {{ $payroll->payslip_number ?? '-' }} &nbsp;|&nbsp; Issued: {{ now()->format('d M Y') }}</p>
    </div>

    {{-- Employee & payment details --}}
    <table class="info-grid">
        <tr>
            <td class="left">
                <div class="section-title">Employee Details</div>
                <div class="info-box">
                    <div class="info-row"><span class="label">Name</span><span class="value">{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</span></div>
                    <div class="info-row"><span class="label">Employee No.</span><span class="value">{{ $payroll->employee->employee_number ?? '-' }}</span></div>
                    <div class="info-row"><span class="label">Department</span><span class="value">{{ $payroll->employee->department ?? '-' }}</span></div>
                    <div class="info-row"><span class="label">Position</span><span class="value">{{ $payroll->employee->position ?? '-' }}</span></div>
                    @if($payroll->employee->nssf_number)
                    <div class="info-row"><span class="label">NSSF Number</span><span class="value">{{ $payroll->employee->nssf_number }}</span></div>
                    @endif
                    @if($payroll->employee->nhif_number)
                    <div class="info-row"><span class="label">NHIF Number</span><span class="value">{{ $payroll->employee->nhif_number }}</span></div>
                    @endif
                    @if($payroll->employee->tin)
                    <div class="info-row"><span class="label">TIN</span><span class="value">{{ $payroll->employee->tin }}</span></div>
                    @endif
                </div>
            </td>
            <td class="right">
                <div class="section-title">Payment Details</div>
                <div class="info-box">
                    <div class="info-row"><span class="label">Status</span><span class="value">{{ ucfirst($payroll->status) }}</span></div>
                    <div class="info-row"><span class="label">Pay Period</span><span class="value">{{ $payroll->period }}</span></div>
                    <div class="info-row"><span class="label">Paid Date</span><span class="value">{{ $payroll->paid_at ? $payroll->paid_at->format('d M Y') : '-' }}</span></div>
                    <div class="info-row"><span class="label">Payment Method</span><span class="value">{{ $payroll->payment_method ?? 'Bank Transfer' }}</span></div>
                    <div class="info-row"><span class="label">Reference</span><span class="value">{{ $payroll->payment_reference ?? '-' }}</span></div>
                    <div class="info-row"><span class="label">Bank</span><span class="value">{{ $payroll->employee->bank_name ?? '-' }}</span></div>
                    <div class="info-row"><span class="label">Account</span><span class="value">{{ $payroll->employee->bank_account_number ?? '-' }}</span></div>
                </div>
            </td>
        </tr>
    </table>

    {{-- Earnings & deductions side by side --}}
    <table class="ledger">
        <tr>
            <td class="left">
                <div class="section-title">Earnings</div>
                <table class="account">
                    <tr><th>Description</th><th>Amount (TZS)</th></tr>
                    <tr><td>Basic Salary</td><td>{{ number_format($payroll->basic_salary, 2) }}</td></tr>
                    <tr><td>Housing Allowance</td><td>{{ number_format($payroll->housing_allowance, 2) }}</td></tr>
                    <tr><td>Transport Allowance</td><td>{{ number_format($payroll->transport_allowance, 2) }}</td></tr>
                    <tr><td>Medical Allowance</td><td>{{ number_format($payroll->medical_allowance, 2) }}</td></tr>
                    <tr><td>Meal Allowance</td><td>{{ number_format($payroll->meal_allowance, 2) }}</td></tr>
                    @if($payroll->other_allowances > 0)
                    <tr><td>Other Allowances</td><td>{{ number_format($payroll->other_allowances, 2) }}</td></tr>
                    @endif
                    @if($payroll->overtime_pay > 0)
                    <tr><td>Overtime ({{ $payroll->overtime_hours }}h @ {{ number_format($payroll->overtime_rate, 2) }})</td><td>{{ number_format($payroll->overtime_pay, 2) }}</td></tr>
                    @endif
                    @if($payroll->bonus > 0)
                    <tr><td>Bonus</td><td>{{ number_format($payroll->bonus, 2) }}</td></tr>
                    @endif
                    @if($payroll->commission > 0)
                    <tr><td>Commission</td><td>{{ number_format($payroll->commission, 2) }}</td></tr>
                    @endif
                    <tr class="total"><td>Gross Pay</td><td>{{ number_format($payroll->gross_pay, 2) }}</td></tr>
                </table>
            </td>
            <td class="right">
                <div class="section-title">Deductions</div>
                <table class="account">
                    <tr><th>Description</th><th>Amount (TZS)</th></tr>
                    <tr><td>NSSF (Employee 10%)</td><td>{{ number_format($payroll->nssf_employee, 2) }}</td></tr>
                    <tr><td>NHIF</td><td>{{ number_format($payroll->nhif, 2) }}</td></tr>
                    <tr><td>PAYE Tax</td><td>{{ number_format($payroll->paye_tax, 2) }}</td></tr>
                    @if($payroll->wht_tax > 0)
                    <tr><td>WHT (Allowances)</td><td>{{ number_format($payroll->wht_tax, 2) }}</td></tr>
                    @endif
                    @if($payroll->salary_advance > 0)
                    <tr><td>Salary Advance</td><td>{{ number_format($payroll->salary_advance, 2) }}</td></tr>
                    @endif
                    @if($payroll->loan_deduction > 0)
                    <tr><td>Loan Installment</td><td>{{ number_format($payroll->loan_deduction, 2) }}</td></tr>
                    @endif
                    @if($payroll->other_deductions > 0)
                    <tr><td>Other Deductions</td><td>{{ number_format($payroll->other_deductions, 2) }}</td></tr>
                    @endif
                    <tr class="total"><td>Total Deductions</td><td>{{ number_format($payroll->total_deductions, 2) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Net pay banner --}}
    <table class="netpay">
        <tr>
            <td class="netpay-left" style="width:55%">
                <div class="lbl">Net Pay</div>
                <div class="amt">TZS {{ number_format($payroll->net_pay, 2) }}</div>
            </td>
            <td class="netpay-right">
                <div class="row"><span>Total Earnings</span><b>{{ number_format($payroll->gross_pay, 2) }}</b></div>
                <div class="row"><span>Total Deductions</span><b>{{ number_format($payroll->total_deductions, 2) }}</b></div>
                <div class="row"><span>Take Home %</span><b>{{ $payroll->gross_pay > 0 ? number_format(($payroll->net_pay / $payroll->gross_pay) * 100, 1) : '0.0' }}%</b></div>
            </td>
        </tr>
    </table>

    {{-- Employer contributions --}}
    @if($payroll->sdl > 0 || $payroll->wcf > 0 || $payroll->nssf_employer > 0)
    <div class="section-title" style="margin-top:4px">Employer Contributions <span>(Paid by Employer)</span></div>
    <table class="employer">
        <tr>
            <td class="lbl">NSSF (Employer 10%)</td><td class="val">{{ number_format($payroll->nssf_employer, 2) }}</td>
            <td class="lbl">SDL (4%)</td><td class="val">{{ number_format($payroll->sdl, 2) }}</td>
            <td class="lbl">WCF (1%)</td><td class="val">{{ number_format($payroll->wcf, 2) }}</td>
            <td class="total-lbl">Total Employer Cost</td><td class="total-val">{{ number_format($payroll->employer_cost, 2) }}</td>
        </tr>
    </table>
    @endif

    {{-- Signatures --}}
    <table class="signatures">
        <tr>
            <td><div class="sign-line">Prepared By</div></td>
            <td><div class="sign-line">Approved By</div></td>
            <td><div class="sign-line">Employee Signature</div></td>
        </tr>
    </table>

    <div class="verify">
        Verify this payslip by scanning the QR code. Payslip No: {{ $payroll->payslip_number ?? '-' }} — Period: {{ $payroll->period }} — Net Pay: TZS {{ number_format($payroll->net_pay, 2) }}
    </div>

    <div class="footer">
        This is a computer-generated payslip and does not require a signature. | {{ config('app.name') }} | Generated {{ now()->format('d M Y H:i:s') }}
    </div>
</body>
</html>
