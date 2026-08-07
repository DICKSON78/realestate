<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Property;
use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Lead;
use App\Models\SiteVisit;
use App\Models\SupportTicket;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'client') {
            return redirect('/client/dashboard');
        }
        if ($user->branch_id && !in_array($user->role, ['super_admin', 'ceo', 'director'])) {
            return redirect('/branch/dashboard');
        }
        $role = $user->role;

        $propertyQuery = Property::query();
        $clientQuery = Client::query();
        $contractQuery = Contract::query();
        $leadQuery = Lead::query();
        $visitQuery = SiteVisit::query();
        $paymentQuery = ContractPayment::query();

        if ($role === 'agent' || $role === 'sales_officer' || $role === 'site_officer') {
            $leadQuery->where('assigned_to', $user->id);
            $visitQuery->where('assigned_officer', $user->id);
            $clientQuery->whereHas('contracts', fn($q) => $q->whereIn('id', Contract::where('created_by', $user->id)->pluck('id')));
        } elseif ($role === 'branch_manager') {
            $propertyQuery->where('branch_id', $user->branch_id);
            $clientQuery->where('branch_id', $user->branch_id);
            $contractQuery->whereHas('property', fn($q) => $q->where('branch_id', $user->branch_id));
            $leadQuery->whereHas('assignedTo', fn($q) => $q->where('branch_id', $user->branch_id));
            $visitQuery->whereHas('assignedOfficer', fn($q) => $q->where('branch_id', $user->branch_id));
        } elseif ($role === 'accountant') {
            // Accountant sees financial data only
        }

        $totalProperties = (clone $propertyQuery)->count();
        $availableProperties = (clone $propertyQuery)->where('status', 'available')->count();
        $soldProperties = (clone $propertyQuery)->where('status', 'sold')->count();
        $totalClients = (clone $clientQuery)->count();
        $activeClients = (clone $clientQuery)->where('status', 'active')->count();
        $totalContracts = (clone $contractQuery)->count();
        $pendingLeads = (clone $leadQuery)->whereIn('stage', ['new', 'contacted'])->count();
        $upcomingVisits = (clone $visitQuery)->where('scheduled_date', '>=', now())->count();
        $openTickets = SupportTicket::where('status', 'open')->count();

        $monthlyRevenueTotal = (clone $contractQuery)
            ->whereMonth('start_date', now()->month)
            ->whereYear('start_date', now()->year)
            ->sum('total_amount');

        $recentLeads = (clone $leadQuery)->with('assignedTo')->latest()->take(5)->get();
        $recentVisits = (clone $visitQuery)->with('client', 'assignedOfficer')->latest()->take(5)->get();
        $recentActivities = Activity::when(
            $user->branch_id && !in_array($user->role, ['super_admin', 'ceo', 'director']),
            fn ($q) => $q->where('branch_id', $user->branch_id)
        )->latest()->take(10)->get();

        $monthlyRevenue = (clone $contractQuery)
            ->select(DB::raw("DATE_FORMAT(start_date, '%b %Y') as month"), DB::raw('sum(total_amount) as total'))
            ->whereYear('start_date', now()->year)
            ->groupBy(DB::raw("DATE_FORMAT(start_date, '%b %Y')"), DB::raw('MONTH(start_date)'))
            ->orderBy(DB::raw('MONTH(start_date)'))
            ->get();

        $monthlyPayments = (clone $paymentQuery)
            ->select(DB::raw("DATE_FORMAT(payment_date, '%b %Y') as month"), DB::raw('sum(amount) as total'))
            ->whereYear('payment_date', now()->year)
            ->where('status', 'verified')
            ->groupBy(DB::raw("DATE_FORMAT(payment_date, '%b %Y')"), DB::raw('MONTH(payment_date)'))
            ->orderBy(DB::raw('MONTH(payment_date)'))
            ->get();

        $leadStages = (clone $leadQuery)
            ->select('stage', DB::raw('count(*) as count'))
            ->groupBy('stage')
            ->get();

        $propertyStatuses = (clone $propertyQuery)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalProperties' => $totalProperties,
                'availableProperties' => $availableProperties,
                'soldProperties' => $soldProperties,
                'totalClients' => $totalClients,
                'activeClients' => $activeClients,
                'totalContracts' => $totalContracts,
                'pendingLeads' => $pendingLeads,
                'upcomingVisits' => $upcomingVisits,
                'openTickets' => $openTickets,
                'monthlyRevenueTotal' => $monthlyRevenueTotal,
            ],
            'monthlyRevenue' => $monthlyRevenue,
            'monthlyPayments' => $monthlyPayments,
            'leadStages' => $leadStages,
            'propertyStatuses' => $propertyStatuses,
            'recentLeads' => $recentLeads,
            'recentVisits' => $recentVisits,
            'recentActivities' => $recentActivities,
        ]);
    }
}
