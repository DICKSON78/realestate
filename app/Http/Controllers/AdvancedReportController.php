<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Expense;
use App\Models\Lead;
use App\Models\Property;
use App\Models\SiteVisit;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdvancedReportController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Reports/Advanced', [
            'branches' => Branch::orderBy('name')->get(['id', 'name']),
            'agents' => User::whereIn('role', ['super_admin', 'ceo', 'branch_manager', 'site_officer', 'sales_officer'])
                ->orderBy('name')->get(['id', 'name']),
            'tab' => (int) $request->query('tab', 0),
        ]);
    }

    public function branchPnl(Request $request)
    {
        $branchId = $request->branch_id;
        $year = $request->year ?? now()->year;

        $branches = $branchId ? Branch::where('id', $branchId)->get() : Branch::all();
        $report = [];

        foreach ($branches as $branch) {
            $propertyIds = Property::whereHas('project', fn($q) => $q->where('branch_id', $branch->id))
                ->pluck('id');

            $monthlyData = [];
            for ($m = 1; $m <= 12; $m++) {
                $revenue = (float) ContractPayment::whereYear('payment_date', $year)
                    ->whereMonth('payment_date', $m)
                    ->where('status', 'verified')
                    ->whereHas('contract', fn($q) => $q->whereIn('property_id', $propertyIds))
                    ->sum('amount');

                $expenses = (float) Expense::whereYear('incurred_date', $year)
                    ->whereMonth('incurred_date', $m)
                    ->where('branch_id', $branch->id)
                    ->sum('amount');

                $monthlyData[] = [
                    'month' => Carbon::create($year, $m)->format('M'),
                    'revenue' => $revenue,
                    'expenses' => $expenses,
                    'profit' => $revenue - $expenses,
                ];
            }

            $report[] = [
                'branch' => $branch->name,
                'monthly' => $monthlyData,
                'totals' => [
                    'revenue' => collect($monthlyData)->sum('revenue'),
                    'expenses' => collect($monthlyData)->sum('expenses'),
                    'profit' => collect($monthlyData)->sum('profit'),
                ],
            ];
        }

        if ($request->export === 'pdf') {
            $html = view('reports.branch-pnl', compact('report', 'year'))->render();
            return Pdf::loadHTML($html)->download("branch-pnl-{$year}.pdf");
        }

        return response()->json($report);
    }

    public function agentPerformance(Request $request)
    {
        $agentId = $request->agent_id;
        $year = $request->year ?? now()->year;

        $agents = $agentId 
            ? User::where('id', $agentId)->get() 
            : User::whereIn('role', ['super_admin', 'ceo', 'branch_manager', 'site_officer', 'sales_officer'])->get();

        $report = $agents->map(function ($agent) use ($year) {
            $deals = Contract::where('created_by', $agent->id)
                ->whereYear('created_at', $year)
                ->get();

            $leadsCount = Lead::where('assigned_to', $agent->id)
                ->whereYear('created_at', $year)
                ->count();

            $convertedLeads = Lead::where('assigned_to', $agent->id)
                ->where('stage', 'sold')
                ->whereYear('created_at', $year)
                ->count();

            return [
                'agent' => $agent->name,
                'deals_closed' => $deals->whereIn('status', ['active', 'completed'])->count(),
                'total_revenue' => (float) $deals->whereIn('status', ['active', 'completed'])->sum('total_amount'),
                'leads_assigned' => $leadsCount,
                'conversion_rate' => $leadsCount > 0 ? round(($convertedLeads / $leadsCount) * 100, 1) : 0,
                'avg_deal_value' => $deals->whereIn('status', ['active', 'completed'])->count() > 0
                    ? (float) $deals->whereIn('status', ['active', 'completed'])->avg('total_amount')
                    : 0,
            ];
        });

        if ($request->export === 'pdf') {
            $html = view('reports.agent-performance', compact('report', 'year'))->render();
            return Pdf::loadHTML($html)->download("agent-performance-{$year}.pdf");
        }

        return response()->json($report);
    }

    public function salesForecast(Request $request)
    {
        $pipeline = [
            'new' => ['value' => 0, 'weight' => 0.05],
            'contacted' => ['value' => 0, 'weight' => 0.1],
            'interested' => ['value' => 0, 'weight' => 0.2],
            'negotiating' => ['value' => 0, 'weight' => 0.4],
            'reserved' => ['value' => 0, 'weight' => 0.8],
        ];

        $leads = Lead::whereIn('stage', array_keys($pipeline))->get();
        foreach ($leads as $lead) {
            $budget = ($lead->budget_min + $lead->budget_max) / 2 ?: 0;
            $stage = $lead->stage;
            if (isset($pipeline[$stage])) {
                $pipeline[$stage]['value'] += $budget;
            }
        }

        $forecast = [];
        $totalWeighted = 0;
        foreach ($pipeline as $stage => $data) {
            $weighted = $data['value'] * $data['weight'];
            $totalWeighted += $weighted;
            $forecast[] = [
                'stage' => $stage,
                'stage_label' => ucwords(str_replace('_', ' ', $stage)),
                'value' => $data['value'],
                'weight' => $data['weight'],
                'weighted_value' => $weighted,
                'count' => $leads->where('stage', $stage)->count(),
            ];
        }

        $recentContracts = Contract::whereIn('status', ['active', 'completed'])
            ->where('created_at', '>=', now()->subMonths(3))
            ->get();
        $avgMonthlyRevenue = $recentContracts->count() > 0 
            ? $recentContracts->sum('total_amount') / max(3, $recentContracts->count())
            : 0;

        return response()->json([
            'pipeline' => $forecast,
            'total_weighted_forecast' => $totalWeighted,
            'avg_monthly_revenue' => $avgMonthlyRevenue,
            'projected_annual' => $avgMonthlyRevenue * 12,
        ]);
    }

    public function propertyAnalytics(Request $request)
    {
        $total = Property::count();
        $sold = Property::where('status', 'sold')->count();
        $available = Property::where('status', 'available')->count();

        $byType = Property::with('propertyType')
            ->get()
                ->groupBy(fn($p) => $p->propertyType?->name ?? 'Other')
            ->map(fn($items, $type) => [
                'type' => $type,
                'count' => $items->count(),
                'avg_price' => (float) $items->avg('price'),
                'min_price' => (float) $items->min('price'),
                'max_price' => (float) $items->max('price'),
            ])
            ->values();

        $avgTimeOnMarket = Contract::whereIn('status', ['active', 'completed'])
            ->whereNotNull('start_date')
            ->get()
            ->avg(fn($c) => $c->created_at->diffInDays($c->start_date) ?: 0);

        return response()->json([
            'total' => $total,
            'sold' => $sold,
            'available' => $available,
            'reserved' => Property::where('status', 'reserved')->count(),
            'by_type' => $byType,
            'avg_time_on_market_days' => round($avgTimeOnMarket, 1),
            'total_value' => (float) Property::sum('price'),
        ]);
    }
}
