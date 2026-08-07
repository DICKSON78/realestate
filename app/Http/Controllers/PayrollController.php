<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Services\PayrollService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->period ?? now()->format('Y-m');

        $payrolls = Payroll::with('employee')
            ->where('period', $period)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'totalGross' => (float) Payroll::where('period', $period)->sum('gross_pay'),
            'totalNet' => (float) Payroll::where('period', $period)->sum('net_pay'),
            'paid' => (float) Payroll::where('period', $period)->where('status', 'paid')->sum('net_pay'),
            'pending' => (float) Payroll::where('period', $period)->where('status', 'pending')->sum('net_pay'),
            'totalPaye' => (float) Payroll::where('period', $period)->sum('paye_tax'),
            'totalNssf' => (float) Payroll::where('period', $period)->sum('nssf_employee'),
            'totalNhif' => (float) Payroll::where('period', $period)->sum('nhif'),
            'employeeCount' => Payroll::where('period', $period)->count(),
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
            'other_deductions' => 'nullable|numeric|min:0',
        ]);

        $basic = (float) $payroll->basic_salary;
        $housing = (float) ($data['housing_allowance'] ?? $payroll->housing_allowance);
        $transport = (float) ($data['transport_allowance'] ?? $payroll->transport_allowance);
        $medical = (float) ($data['medical_allowance'] ?? $payroll->medical_allowance);
        $meal = (float) ($data['meal_allowance'] ?? $payroll->meal_allowance);
        $otherAllow = (float) ($data['other_allowances'] ?? $payroll->other_allowances);
        $otherDed = (float) ($data['other_deductions'] ?? $payroll->other_deductions);

        $service = new PayrollService();
        $nssf = $service->calculateNssf($basic);
        $nhif = $service->calculateNhif($basic);
        $grossPay = $basic + $housing + $transport + $medical + $meal + $otherAllow;
        $taxableIncome = $grossPay - $nssf['employee'];
        $paye = $service->calculatePaye(max(0, $taxableIncome));
        $totalDeductions = $nssf['employee'] + $nhif + $paye + $otherDed;
        $netPay = round($grossPay - $totalDeductions, 2);

        $payroll->update([
            'housing_allowance' => $housing,
            'transport_allowance' => $transport,
            'medical_allowance' => $medical,
            'meal_allowance' => $meal,
            'other_allowances' => $otherAllow,
            'other_deductions' => $otherDed,
            'gross_pay' => $grossPay,
            'nssf_employee' => $nssf['employee'],
            'nssf_employer' => $nssf['employer'],
            'nhif' => $nhif,
            'paye_tax' => $paye,
            'total_deductions' => $totalDeductions,
            'net_pay' => $netPay,
            'allowances' => $housing + $transport + $medical + $meal + $otherAllow,
            'deductions' => $totalDeductions,
            'net_salary' => $netPay,
        ]);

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
        $pdf = Pdf::loadView('pdf.payslip', ['payroll' => $payroll]);
        return $pdf->download("payslip-{$payroll->employee->first_name}-{$payroll->period}.pdf");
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
