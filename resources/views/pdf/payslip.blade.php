<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip - {{ $payroll->period }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; font-size: 10px; color: #1f2937; padding: 30px; }
        .header { text-align: center; border-bottom: 2px solid #541A1A; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #541A1A; font-size: 20px; margin-bottom: 4px; }
        .header p { color: #6b7280; font-size: 11px; }
        .section-title { background: #541A1A; color: #fff; padding: 6px 12px; font-size: 11px; font-weight: bold; margin-bottom: 8px; border-radius: 4px; }
        .info-grid { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 15px; }
        .info-grid > div { flex: 1; min-width: 200px; }
        .info-row { display: flex; justify-content: space-between; padding: 3px 0; border-bottom: 1px dotted #e5e7eb; }
        .info-row .label { color: #6b7280; }
        .info-row .value { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { background: #f3f4f6; padding: 6px 10px; text-align: left; font-size: 10px; font-weight: bold; color: #374151; border-bottom: 1px solid #d1d5db; }
        td { padding: 5px 10px; border-bottom: 1px solid #e5e7eb; }
        td:last-child, th:last-child { text-align: right; }
        .total-row td { font-weight: bold; border-top: 2px solid #541A1A; border-bottom: none; padding-top: 8px; }
        .net-pay { background: #fef2f2; border: 2px solid #541A1A; border-radius: 8px; padding: 12px 20px; text-align: center; margin: 15px 0; }
        .net-pay .amount { font-size: 24px; font-weight: bold; color: #541A1A; }
        .net-pay .label { font-size: 10px; color: #6b7280; }
        .footer { text-align: center; color: #9ca3af; font-size: 8px; margin-top: 20px; padding-top: 10px; border-top: 1px solid #e5e7eb; }
        .bank-details { background: #f9fafb; border-radius: 6px; padding: 10px 14px; margin-bottom: 15px; font-size: 9px; }
        .bank-details strong { color: #374151; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PAYSLIP</h1>
        <p>Period: {{ $payroll->period }} | Payslip No: {{ $payroll->payslip_number ?? '-' }} | Generated: {{ now()->format('d M Y') }}</p>
    </div>

    <div class="info-grid">
        <div>
            <div class="section-title">Employee Details</div>
            <div class="info-row"><span class="label">Name</span><span class="value">{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</span></div>
            <div class="info-row"><span class="label">Employee No.</span><span class="value">{{ $payroll->employee->employee_number }}</span></div>
            <div class="info-row"><span class="label">Department</span><span class="value">{{ $payroll->employee->department }}</span></div>
            <div class="info-row"><span class="label">Position</span><span class="value">{{ $payroll->employee->position }}</span></div>
        </div>
        <div>
            <div class="section-title">Payment Details</div>
            <div class="info-row"><span class="label">Status</span><span class="value">{{ ucfirst($payroll->status) }}</span></div>
            <div class="info-row"><span class="label">Paid Date</span><span class="value">{{ $payroll->paid_at ? $payroll->paid_at->format('d M Y') : '-' }}</span></div>
            <div class="info-row"><span class="label">Payment Method</span><span class="value">{{ $payroll->payment_method ?? '-' }}</span></div>
            <div class="info-row"><span class="label">Reference</span><span class="value">{{ $payroll->payment_reference ?? '-' }}</span></div>
        </div>
    </div>

    @if($payroll->employee->bank_name)
    <div class="bank-details">
        <strong>Bank Details:</strong> {{ $payroll->employee->bank_name }} |
        Account: {{ $payroll->employee->bank_account_number ?? '-' }} |
        Name: {{ $payroll->employee->bank_account_name ?? '-' }} |
        Branch: {{ $payroll->employee->bank_branch ?? '-' }}
    </div>
    @endif

    <table>
        <thead>
            <tr><th>Earnings</th><th>Amount (TZS)</th></tr>
        </thead>
        <tbody>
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
            <tr class="total-row"><td>Gross Pay</td><td>{{ number_format($payroll->gross_pay, 2) }}</td></tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr><th>Deductions</th><th>Amount (TZS)</th></tr>
        </thead>
        <tbody>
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
            <tr class="total-row"><td>Total Deductions</td><td>{{ number_format($payroll->total_deductions, 2) }}</td></tr>
        </tbody>
    </table>

    <div class="net-pay">
        <div class="label">NET PAY</div>
        <div class="amount">TZS {{ number_format($payroll->net_pay, 2) }}</div>
    </div>

    @if($payroll->sdl > 0 || $payroll->wcf > 0 || $payroll->nssf_employer > 0)
    <div class="bank-details">
        <strong>Employer Contributions:</strong>
        NSSF: {{ number_format($payroll->nssf_employer, 2) }} |
        SDL: {{ number_format($payroll->sdl, 2) }} |
        WCF: {{ number_format($payroll->wcf, 2) }} |
        Total Employer Cost: TZS {{ number_format($payroll->employer_cost, 2) }}
    </div>
    @endif

    @if($payroll->employee->tin || $payroll->employee->nssf_number || $payroll->employee->nhif_number)
    <table>
        <thead>
            <tr><th>Statutory Numbers</th><th></th></tr>
        </thead>
        <tbody>
            @if($payroll->employee->tin)<tr><td>TIN</td><td style="text-align:right">{{ $payroll->employee->tin }}</td></tr>@endif
            @if($payroll->employee->nssf_number)<tr><td>NSSF Number</td><td style="text-align:right">{{ $payroll->employee->nssf_number }}</td></tr>@endif
            @if($payroll->employee->nhif_number)<tr><td>NHIF Number</td><td style="text-align:right">{{ $payroll->employee->nhif_number }}</td></tr>@endif
        </tbody>
    </table>
    @endif

    <div class="footer">
        This is a computer-generated document. | {{ config('app.name') }} | {{ now()->format('Y-m-d H:i:s') }}
    </div>
</body>
</html>
