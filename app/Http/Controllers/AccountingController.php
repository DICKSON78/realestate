<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Expense;
use App\Models\Payroll;
use App\Models\Commission;
use App\Models\Property;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AccountingController extends Controller
{
    public function index()
    {
        $period = request('period', now()->format('Y-m'));

        $revenue = (float) ContractPayment::where('status', 'verified')
            ->whereYear('payment_date', now()->year)
            ->whereMonth('payment_date', now()->month)
            ->sum('amount');

        $expenses = (float) Expense::whereYear('incurred_date', now()->year)
            ->whereMonth('incurred_date', now()->month)
            ->sum('amount');

        $payrollCost = (float) Payroll::where('status', 'paid')
            ->where('period', $period)
            ->sum('gross_pay');

        $commissions = (float) Commission::where('status', 'paid')
            ->sum('commission_amount');

        $receivables = (float) Contract::whereNotIn('status', ['cancelled', 'terminated'])
            ->get()
            ->sum(fn($c) => $c->balance);

        $propertyValue = (float) Property::sum('price');

        $totalRevenue = (float) ContractPayment::where('status', 'verified')
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        return Inertia::render('Accounting/Index', [
            'stats' => [
                'monthlyRevenue' => $revenue,
                'monthlyExpenses' => $expenses,
                'payrollCost' => $payrollCost,
                'commissions' => $commissions,
                'receivables' => $receivables,
                'propertyValue' => $propertyValue,
                'totalRevenue' => $totalRevenue,
                'netProfit' => $revenue - $expenses - $payrollCost - $commissions,
                'period' => $period,
            ],
            'revenueTrend' => $this->monthlyRevenueTrend(),
            'expenseBreakdown' => $this->expenseBreakdown(),
        ]);
    }

    public function profitLoss(Request $request)
    {
        $year = $request->year ?? now()->year;
        $period = $request->period ?? now()->format('Y-m');

        $payments = ContractPayment::where('status', 'verified')
            ->when($request->period, fn($q) => $q->where('payment_date', 'like', "$period%"))
            ->when(!$request->period && $year, fn($q) => $q->whereYear('payment_date', $year))
            ->sum('amount');

        $receivablesIncome = Contract::whereNotIn('status', ['cancelled', 'terminated'])
            ->get()->sum(fn($c) => $c->total_paid);

        $operatingExpenses = (float) Expense::when($request->period, fn($q) => $q->where('incurred_date', 'like', "$period%"))
            ->when(!$request->period && $year, fn($q) => $q->whereYear('incurred_date', $year))
            ->sum('amount');

        $salaryExpense = (float) Payroll::where('status', 'paid')
            ->when($request->period, fn($q) => $q->where('period', $period))
            ->when(!$request->period && $year, fn($q) => $q->where('period', 'like', "$year-%"))
            ->sum('gross_pay');

        $commissionExpense = (float) Commission::where('status', 'paid')
            ->when($request->period, fn($q) => $q->where('created_at', 'like', "$period%"))
            ->when(!$request->period && $year, fn($q) => $q->whereYear('created_at', $year))
            ->sum('commission_amount');

        $totalExpenses = $operatingExpenses + $salaryExpense + $commissionExpense;
        $netProfit = $payments - $totalExpenses;
        $categories = Expense::when($request->period, fn($q) => $q->where('incurred_date', 'like', "$period%"))
            ->when(!$request->period && $year, fn($q) => $q->whereYear('incurred_date', $year))
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->get();

        $report = [
            'period' => $period,
            'year' => $year,
            'revenue' => [
                'payment_collections' => $payments,
                'total_revenue' => $payments,
            ],
            'expenses' => [
                'operating_expenses' => $operatingExpenses,
                'salary_expense' => $salaryExpense,
                'commission_expense' => $commissionExpense,
                'total_expenses' => $totalExpenses,
            ],
            'net_profit' => $netProfit,
            'net_margin' => $payments > 0 ? round(($netProfit / $payments) * 100, 1) : 0,
        ];

        if ($request->wantsJson()) {
            return response()->json(['report' => $report, 'categories' => $categories]);
        }

        return Inertia::render('Accounting/ProfitLoss', [
            'report' => $report,
            'categories' => $categories,
        ]);
    }

    public function balanceSheet(Request $request)
    {
        $propertyAssets = (float) Property::sum('price');
        $cashInBank = (float) ContractPayment::where('status', 'verified')->sum('amount');
        $receivables = (float) Contract::whereNotIn('status', ['cancelled', 'terminated'])
            ->get()->sum(fn($c) => $c->balance);
        $totalAssets = $propertyAssets + $cashInBank + $receivables;

        $pendingPayments = (float) ContractPayment::where('status', 'unverified')->sum('amount');
        $unpaidPayroll = (float) Payroll::where('status', 'pending')->sum('net_pay');
        $unpaidCommissions = (float) Commission::whereNotIn('status', ['paid'])->sum('commission_amount');
        $totalLiabilities = $pendingPayments + $unpaidPayroll + $unpaidCommissions;

        $equity = $totalAssets - $totalLiabilities;

        $report = [
            'assets' => [
                'property_holdings' => $propertyAssets,
                'cash_received' => $cashInBank,
                'accounts_receivable' => $receivables,
                'total_assets' => $totalAssets,
            ],
            'liabilities' => [
                'pending_payments' => $pendingPayments,
                'unpaid_payroll' => $unpaidPayroll,
                'unpaid_commissions' => $unpaidCommissions,
                'total_liabilities' => $totalLiabilities,
            ],
            'equity' => $equity,
        ];

        if ($request->wantsJson()) {
            return response()->json(['report' => $report]);
        }

        return Inertia::render('Accounting/BalanceSheet', ['report' => $report]);
    }

    public function trialBalance(Request $request)
    {
        $accounts = collect();

        $totalRevenue = (float) ContractPayment::where('status', 'verified')->sum('amount');
        $accounts->push(['account' => 'Revenue - Contract Payments', 'type' => 'Revenue', 'debit' => 0, 'credit' => $totalRevenue]);

        $totalExpenses = (float) Expense::sum('amount');
        $accounts->push(['account' => 'Operating Expenses', 'type' => 'Expense', 'debit' => $totalExpenses, 'credit' => 0]);

        $salaryExpense = (float) Payroll::sum('gross_pay');
        $accounts->push(['account' => 'Salary Expense', 'type' => 'Expense', 'debit' => $salaryExpense, 'credit' => 0]);

        $commissionExpense = (float) Commission::sum('commission_amount');
        $accounts->push(['account' => 'Commission Expense', 'type' => 'Expense', 'debit' => $commissionExpense, 'credit' => 0]);

        $propertyAssets = (float) Property::sum('price');
        $accounts->push(['account' => 'Property Holdings', 'type' => 'Asset', 'debit' => $propertyAssets, 'credit' => 0]);

        $receivables = (float) Contract::whereNotIn('status', ['cancelled', 'terminated'])
            ->get()->sum(fn($c) => $c->balance);
        $accounts->push(['account' => 'Accounts Receivable', 'type' => 'Asset', 'debit' => $receivables, 'credit' => 0]);

        $pendingPayments = (float) ContractPayment::where('status', 'unverified')->sum('amount');
        $accounts->push(['account' => 'Unverified Payments', 'type' => 'Liability', 'debit' => 0, 'credit' => $pendingPayments]);

        $unpaidPayroll = (float) Payroll::where('status', 'pending')->sum('net_pay');
        $accounts->push(['account' => 'Unpaid Payroll', 'type' => 'Liability', 'debit' => 0, 'credit' => $unpaidPayroll]);

        $totals = [
            'debit' => $accounts->sum('debit'),
            'credit' => $accounts->sum('credit'),
        ];

        if ($request->wantsJson()) {
            return response()->json(['accounts' => $accounts, 'totals' => $totals]);
        }

        return Inertia::render('Accounting/TrialBalance', [
            'accounts' => $accounts,
            'totals' => $totals,
        ]);
    }

    public function cashFlow(Request $request)
    {
        $year = $request->year ?? now()->year;

        $monthly = collect();
        for ($m = 1; $m <= 12; $m++) {
            $month = str_pad((string) $m, 2, '0', STR_PAD_LEFT);
            $inflow = (float) ContractPayment::where('status', 'verified')
                ->whereYear('payment_date', $year)
                ->whereMonth('payment_date', $m)
                ->sum('amount');

            $outflow = (float) Expense::whereYear('incurred_date', $year)
                ->whereMonth('incurred_date', $m)
                ->sum('amount');

            $payrollOut = (float) Payroll::where('status', 'paid')
                ->where('period', 'like', "$year-$month%")
                ->sum('net_pay');

            $totalOut = $outflow + $payrollOut;

            $monthly->push([
                'month' => "$year-$month",
                'inflow' => $inflow,
                'outflow' => $totalOut,
                'net' => $inflow - $totalOut,
            ]);
        }

        $data = [
            'monthly' => $monthly,
            'year' => $year,
            'totals' => [
                'inflow' => $monthly->sum('inflow'),
                'outflow' => $monthly->sum('outflow'),
                'net' => $monthly->sum('net'),
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json($data);
        }

        return Inertia::render('Accounting/CashFlow', $data);
    }

    public function downloadPdf(Request $request, string $type)
    {
        $data = match ($type) {
            'pnl' => $this->profitLossData($request),
            'balance-sheet' => $this->balanceSheetData($request),
            'trial-balance' => $this->trialBalanceData($request),
            'cash-flow' => $this->cashFlowData($request),
            default => abort(404),
        };

        $titles = [
            'pnl' => 'Profit & Loss Statement',
            'balance-sheet' => 'Balance Sheet',
            'trial-balance' => 'Trial Balance',
            'cash-flow' => 'Cash Flow Statement',
        ];

        $pdf = Pdf::loadView('pdf.report', [
            'title' => $titles[$type],
            'reportType' => $type,
            'data' => $data,
        ]);

        $filename = str_replace(' ', '_', $titles[$type]) . '_' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

    private function profitLossData(Request $request): array
    {
        $year = $request->year ?? now()->year;
        $period = $request->period ?? now()->format('Y-m');

        $payments = (float) ContractPayment::where('status', 'verified')
            ->when($request->period, fn($q) => $q->where('payment_date', 'like', "$period%"))
            ->when(!$request->period && $year, fn($q) => $q->whereYear('payment_date', $year))
            ->sum('amount');

        $operatingExpenses = (float) Expense::when($request->period, fn($q) => $q->where('incurred_date', 'like', "$period%"))
            ->when(!$request->period && $year, fn($q) => $q->whereYear('incurred_date', $year))
            ->sum('amount');

        $salaryExpense = (float) Payroll::where('status', 'paid')
            ->when($request->period, fn($q) => $q->where('period', $period))
            ->when(!$request->period && $year, fn($q) => $q->where('period', 'like', "$year-%"))
            ->sum('gross_pay');

        $commissionExpense = (float) Commission::where('status', 'paid')
            ->when($request->period, fn($q) => $q->where('created_at', 'like', "$period%"))
            ->when(!$request->period && $year, fn($q) => $q->whereYear('created_at', $year))
            ->sum('commission_amount');

        $totalExpenses = $operatingExpenses + $salaryExpense + $commissionExpense;
        $netProfit = $payments - $totalExpenses;

        return [
            'report' => [
                'period' => $period,
                'year' => $year,
                'revenue' => [
                    'payment_collections' => $payments,
                    'total_revenue' => $payments,
                ],
                'expenses' => [
                    'operating_expenses' => $operatingExpenses,
                    'salary_expense' => $salaryExpense,
                    'commission_expense' => $commissionExpense,
                    'total_expenses' => $totalExpenses,
                ],
                'net_profit' => $netProfit,
                'net_margin' => $payments > 0 ? round(($netProfit / $payments) * 100, 1) : 0,
            ],
        ];
    }

    private function balanceSheetData(Request $request): array
    {
        $propertyAssets = (float) Property::sum('price');
        $cashInBank = (float) ContractPayment::where('status', 'verified')->sum('amount');
        $receivables = (float) Contract::whereNotIn('status', ['cancelled', 'terminated'])
            ->get()->sum(fn($c) => $c->balance);
        $totalAssets = $propertyAssets + $cashInBank + $receivables;

        $pendingPayments = (float) ContractPayment::where('status', 'unverified')->sum('amount');
        $unpaidPayroll = (float) Payroll::where('status', 'pending')->sum('net_pay');
        $unpaidCommissions = (float) Commission::whereNotIn('status', ['paid'])->sum('commission_amount');
        $totalLiabilities = $pendingPayments + $unpaidPayroll + $unpaidCommissions;

        return [
            'report' => [
                'assets' => [
                    'property_holdings' => $propertyAssets,
                    'cash_received' => $cashInBank,
                    'accounts_receivable' => $receivables,
                    'total_assets' => $totalAssets,
                ],
                'liabilities' => [
                    'pending_payments' => $pendingPayments,
                    'unpaid_payroll' => $unpaidPayroll,
                    'unpaid_commissions' => $unpaidCommissions,
                    'total_liabilities' => $totalLiabilities,
                ],
                'equity' => $totalAssets - $totalLiabilities,
            ],
        ];
    }

    private function trialBalanceData(Request $request): array
    {
        $accounts = collect();

        $totalRevenue = (float) ContractPayment::where('status', 'verified')->sum('amount');
        $accounts->push(['account' => 'Revenue - Contract Payments', 'type' => 'Revenue', 'debit' => 0, 'credit' => $totalRevenue]);

        $totalExpenses = (float) Expense::sum('amount');
        $accounts->push(['account' => 'Operating Expenses', 'type' => 'Expense', 'debit' => $totalExpenses, 'credit' => 0]);

        $salaryExpense = (float) Payroll::sum('gross_pay');
        $accounts->push(['account' => 'Salary Expense', 'type' => 'Expense', 'debit' => $salaryExpense, 'credit' => 0]);

        $commissionExpense = (float) Commission::sum('commission_amount');
        $accounts->push(['account' => 'Commission Expense', 'type' => 'Expense', 'debit' => $commissionExpense, 'credit' => 0]);

        $propertyAssets = (float) Property::sum('price');
        $accounts->push(['account' => 'Property Holdings', 'type' => 'Asset', 'debit' => $propertyAssets, 'credit' => 0]);

        $receivables = (float) Contract::whereNotIn('status', ['cancelled', 'terminated'])
            ->get()->sum(fn($c) => $c->balance);
        $accounts->push(['account' => 'Accounts Receivable', 'type' => 'Asset', 'debit' => $receivables, 'credit' => 0]);

        $pendingPayments = (float) ContractPayment::where('status', 'unverified')->sum('amount');
        $accounts->push(['account' => 'Unverified Payments', 'type' => 'Liability', 'debit' => 0, 'credit' => $pendingPayments]);

        $unpaidPayroll = (float) Payroll::where('status', 'pending')->sum('net_pay');
        $accounts->push(['account' => 'Unpaid Payroll', 'type' => 'Liability', 'debit' => 0, 'credit' => $unpaidPayroll]);

        return [
            'accounts' => $accounts,
            'totals' => [
                'debit' => $accounts->sum('debit'),
                'credit' => $accounts->sum('credit'),
            ],
        ];
    }

    private function cashFlowData(Request $request): array
    {
        $year = $request->year ?? now()->year;

        $monthly = collect();
        for ($m = 1; $m <= 12; $m++) {
            $month = str_pad((string) $m, 2, '0', STR_PAD_LEFT);
            $inflow = (float) ContractPayment::where('status', 'verified')
                ->whereYear('payment_date', $year)->whereMonth('payment_date', $m)->sum('amount');

            $outflow = (float) Expense::whereYear('incurred_date', $year)
                ->whereMonth('incurred_date', $m)->sum('amount');

            $payrollOut = (float) Payroll::where('status', 'paid')
                ->where('period', 'like', "$year-$month%")->sum('net_pay');

            $totalOut = $outflow + $payrollOut;

            $monthly->push([
                'month' => "$year-$month",
                'inflow' => $inflow,
                'outflow' => $totalOut,
                'net' => $inflow - $totalOut,
            ]);
        }

        return [
            'monthly' => $monthly,
            'year' => $year,
            'totals' => [
                'inflow' => $monthly->sum('inflow'),
                'outflow' => $monthly->sum('outflow'),
                'net' => $monthly->sum('net'),
            ],
        ];
    }

    private function monthlyRevenueTrend(): array
    {
        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[] = [
                'month' => date('M', mktime(0, 0, 0, $m, 1)),
                'revenue' => (float) ContractPayment::where('status', 'verified')
                    ->whereYear('payment_date', now()->year)
                    ->whereMonth('payment_date', $m)
                    ->sum('amount'),
            ];
        }
        return $months;
    }

    private function expenseBreakdown(): array
    {
        return Expense::select('category', DB::raw('SUM(amount) as total'))
            ->whereYear('incurred_date', now()->year)
            ->groupBy('category')
            ->orderByDesc('total')
            ->get()
            ->toArray();
    }
}
