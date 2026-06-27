<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Lead;
use App\Models\Property;
use App\Models\SiteVisit;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request): JsonResponse
    {
        $year = $request->year ?? now()->year;
        $monthlyData = [];
        for ($i = 1; $i <= 12; $i++) {
            $date = Carbon::create($year, $i);
            $monthlyData[] = [
                'month' => $date->format('M'),
                'contracts' => Contract::whereYear('created_at', $year)->whereMonth('created_at', $i)->count(),
                'revenue' => (float) Contract::whereYear('created_at', $year)->whereMonth('created_at', $i)->whereIn('status', ['active', 'completed'])->sum('total_amount'),
                'payments' => (float) ContractPayment::whereYear('payment_date', $year)->whereMonth('payment_date', $i)->where('status', 'verified')->sum('amount'),
            ];
        }

        return response()->json([
            'year' => $year,
            'monthly' => $monthlyData,
            'totals' => [
                'total_contracts' => Contract::whereYear('created_at', $year)->count(),
                'total_revenue' => (float) Contract::whereYear('created_at', $year)->whereIn('status', ['active', 'completed'])->sum('total_amount'),
                'total_collected' => (float) ContractPayment::whereYear('payment_date', $year)->where('status', 'verified')->sum('amount'),
            ],
        ]);
    }

    public function branchPerformance(Request $request): JsonResponse
    {
        $branches = Branch::withCount(['users', 'projects'])->get()->map(function ($branch) {
            $propertyIds = Property::whereHas('project', fn($q) => $q->where('branch_id', $branch->id))->pluck('id');
            return [
                'id' => $branch->id,
                'name' => $branch->name,
                'type' => $branch->type,
                'staff_count' => $branch->users_count,
                'projects_count' => $branch->projects_count,
                'total_sales' => (float) Contract::whereIn('property_id', $propertyIds)->whereIn('status', ['active', 'completed'])->sum('total_amount'),
                'active_contracts' => Contract::whereIn('property_id', $propertyIds)->where('status', 'active')->count(),
            ];
        });

        return response()->json($branches);
    }

    public function executiveSummary(): JsonResponse
    {
        return response()->json([
            'properties' => [
                'total' => Property::count(),
                'available' => Property::where('status', 'available')->count(),
                'sold' => Property::where('status', 'sold')->count(),
                'reserved' => Property::where('status', 'reserved')->count(),
            ],
            'clients' => [
                'total' => Client::count(),
                'active' => Client::where('status', 'active')->count(),
                'new_this_month' => Client::whereMonth('created_at', now()->month)->count(),
            ],
            'sales' => [
                'total_revenue' => (float) Contract::whereIn('status', ['active', 'completed'])->sum('total_amount'),
                'collected' => (float) ContractPayment::where('status', 'verified')->sum('amount'),
                'pending_balance' => (float) (Contract::whereIn('status', ['active', 'completed'])->sum('total_amount') - ContractPayment::where('status', 'verified')->sum('amount')),
            ],
            'leads' => [
                'total' => Lead::count(),
                'new' => Lead::where('stage', 'new')->count(),
                'conversion_rate' => Lead::count() > 0 ? round((Lead::where('stage', 'sold')->count() / Lead::count()) * 100, 2) : 0,
            ],
            'visits' => [
                'upcoming' => SiteVisit::upcoming()->count(),
                'completed' => SiteVisit::where('status', 'completed')->count(),
            ],
        ]);
    }
}
