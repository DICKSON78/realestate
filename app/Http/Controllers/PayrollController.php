<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Services\PayrollService;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->period ?? now()->format('Y-m');

        $payrolls = Payroll::with('employee.branch')
            ->where('period', $period)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $base = Payroll::where('period', $period);
        $stats = [
            'totalGross' => (float) $base->sum('gross_pay'),
            'totalNet' => (float) $base->sum('net_pay'),
            'paid' => (float) (clone $base)->where('status', 'paid')->sum('net_pay'),
            'pending' => (float) (clone $base)->where('status', 'pending')->sum('net_pay'),
            'totalPaye' => (float) $base->sum('paye_tax'),
            'totalNssf' => (float) $base->sum('nssf_employee'),
            'totalNhif' => (float) $base->sum('nhif'),
            'totalEmployerCost' => (float) $base->sum('employer_cost'),
            'totalNssfEmployer' => (float) $base->sum('nssf_employer'),
            'totalSdl' => (float) $base->sum('sdl'),
            'totalWcf' => (float) $base->sum('wcf'),
            'employeeCount' => $base->count(),
        ];

        return Inertia::render('HR/Payroll/Index', [
            'payrolls' => $payrolls,
            'stats' => $stats,
            'currentPeriod' => $period,
        ]);
    }

    public function generate(Request $request)
    {
        $data = $request->validate(['period' => 'required|string']);

        $employees = Employee::where('status', 'active')->get();
        $service = new PayrollService();
        $generated = 0;

        foreach ($employees as $employee) {
            $exists = Payroll::where('employee_id', $employee->id)
                ->where('period', $data['period'])
                ->exists();

            if (!$exists) {
                $payload = $service->generatePayroll($employee, $data['period']);
                Payroll::create($payload);
                $generated++;
            }
        }

        return back()->with('flash.success', "Payroll generated for {$generated} employees.");
    }

    public function show($id)
    {
        $payroll = Payroll::with('employee.branch')->findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json($payroll);
        }

        return Inertia::render('HR/Payroll/Payslip', [
            'payroll' => $payroll,
        ]);
    }

    public function update(Request $request, $id)
    {
        $payroll = Payroll::findOrFail($id);

        $data = $request->validate([
            'housing_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
            'medical_allowance' => 'nullable|numeric|min:0',
            'meal_allowance' => 'nullable|numeric|min:0',
            'other_allowances' => 'nullable|numeric|min:0',
            'overtime_hours' => 'nullable|numeric|min:0',
            'overtime_rate' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'commission' => 'nullable|numeric|min:0',
            'salary_advance' => 'nullable|numeric|min:0',
            'loan_deduction' => 'nullable|numeric|min:0',
            'wht_tax' => 'nullable|numeric|min:0',
            'other_deductions' => 'nullable|numeric|min:0',
        ]);

        $input = [
            'basic_salary' => (float) $payroll->basic_salary,
            'housing_allowance' => (float) ($data['housing_allowance'] ?? $payroll->housing_allowance),
            'transport_allowance' => (float) ($data['transport_allowance'] ?? $payroll->transport_allowance),
            'medical_allowance' => (float) ($data['medical_allowance'] ?? $payroll->medical_allowance),
            'meal_allowance' => (float) ($data['meal_allowance'] ?? $payroll->meal_allowance),
            'other_allowances' => (float) ($data['other_allowances'] ?? $payroll->other_allowances),
            'overtime_hours' => (float) ($data['overtime_hours'] ?? $payroll->overtime_hours),
            'overtime_rate' => (float) ($data['overtime_rate'] ?? $payroll->overtime_rate),
            'bonus' => (float) ($data['bonus'] ?? $payroll->bonus),
            'commission' => (float) ($data['commission'] ?? $payroll->commission),
            'salary_advance' => (float) ($data['salary_advance'] ?? $payroll->salary_advance),
            'loan_deduction' => (float) ($data['loan_deduction'] ?? $payroll->loan_deduction),
            'other_deductions' => (float) ($data['other_deductions'] ?? $payroll->other_deductions),
            'wht_tax' => isset($data['wht_tax']) ? (float) $data['wht_tax'] : $payroll->wht_tax,
        ];

        $service = new PayrollService();
        $computed = $service->compute($input);

        $payroll->update($computed);

        return back()->with('flash.success', 'Payroll updated successfully.');
    }

    public function markPaid($id)
    {
        $payroll = Payroll::findOrFail($id);
        $payroll->update(['status' => 'paid', 'paid_at' => now()]);
        app(\App\Services\JournalAutoPoster::class)->postPayroll($payroll);
        return back()->with('flash.success', 'Payroll marked as paid.');
    }

    public function downloadPayslip($id)
    {
        $payroll = Payroll::with('employee.branch')->findOrFail($id);

        $qrCode = null;
        try {
            $data = implode('|', [
                'PAYSLIP',
                $payroll->payslip_number ?? (string) $payroll->id,
                ($payroll->employee->first_name ?? '') . ' ' . ($payroll->employee->last_name ?? ''),
                $payroll->period,
                number_format((float) $payroll->gross_pay, 2),
                number_format((float) $payroll->net_pay, 2),
            ]);
            $qr = new QrCode(
                data: $data,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::Medium,
                size: 180,
                margin: 0,
                roundBlockSizeMode: RoundBlockSizeMode::Margin,
                foregroundColor: new Color(84, 26, 26),
                backgroundColor: new Color(255, 255, 255),
            );
            $writer = new PngWriter();
            $result = $writer->write($qr);
            $qrCode = $result->getDataUri();
        } catch (\Exception $e) {
            \Log::warning('Payslip QR generation failed: ' . $e->getMessage());
        }

        $pdf = Pdf::loadView('pdf.payslip', ['payroll' => $payroll, 'qrCode' => $qrCode]);
        return $pdf->download("payslip-{$payroll->employee->first_name}-{$payroll->period}.pdf");
    }

    public function bankExport(Request $request): StreamedResponse
    {
        $period = $request->period ?? now()->format('Y-m');

        $payrolls = Payroll::with('employee')
            ->where('period', $period)
            ->where('status', 'paid')
            ->orderBy('employee_id')
            ->get();

        $filename = "bank-export-{$period}.csv";

        return response()->streamDownload(function () use ($payrolls) {
            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'Employee No.', 'Employee Name', 'Bank', 'Account Name', 'Account Number', 'Branch',
                'Gross Pay', 'Total Deductions', 'Net Pay', 'Status', 'Payslip No.',
            ]);

            foreach ($payrolls as $p) {
                $e = $p->employee;
                fputcsv($out, [
                    $e->employee_number ?? '',
                    ($e->first_name ?? '') . ' ' . ($e->last_name ?? ''),
                    $e->bank_name ?? '',
                    $e->bank_account_name ?? '',
                    $e->bank_account_number ?? '',
                    $e->bank_branch ?? '',
                    $p->gross_pay,
                    $p->total_deductions,
                    $p->net_pay,
                    $p->status,
                    $p->payslip_number ?? '',
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function summary(Request $request)
    {
        $year = $request->year ?? now()->year;
        $monthly = Payroll::selectRaw("
            period,
            SUM(gross_pay) as total_gross,
            SUM(net_pay) as total_net,
            SUM(paye_tax) as total_paye,
            SUM(nssf_employee) as total_nssf,
            SUM(nhif) as total_nhif,
            SUM(employer_cost) as total_employer_cost,
            COUNT(*) as employee_count
        ")->where('period', 'like', "{$year}-%")
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $annualTotals = [
            'gross' => $monthly->sum('total_gross'),
            'net' => $monthly->sum('total_net'),
            'paye' => $monthly->sum('total_paye'),
            'nssf' => $monthly->sum('total_nssf'),
            'nhif' => $monthly->sum('total_nhif'),
            'employerCost' => $monthly->sum('total_employer_cost'),
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'monthly' => $monthly,
                'annualTotals' => $annualTotals,
                'year' => $year,
            ]);
        }

        return Inertia::render('HR/Payroll/Reports', [
            'monthly' => $monthly,
            'annualTotals' => $annualTotals,
            'year' => $year,
        ]);
    }
}
