<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Contract;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\SiteVisit;

class DashboardService
{
    public function executiveStats(): array
    {
        return [
            'total_clients' => Client::count(),
            'total_properties' => Property::count(),
            'available_properties' => Property::where('status', 'available')->count(),
            'sold_properties' => Property::where('status', 'sold')->count(),
            'total_revenue' => (float) Contract::whereIn('status', ['active', 'completed'])->sum('total_amount'),
            'pending_contracts' => Contract::where('status', 'pending_approval')->count(),
            'active_contracts' => Contract::where('status', 'active')->count(),
            'upcoming_visits' => SiteVisit::upcoming()->count(),
            'total_projects' => Project::count(),
            'active_projects' => Project::where('status', 'active')->count(),
            'total_leads' => Lead::count(),
            'new_leads' => Lead::where('stage', 'new')->count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'monthly_revenue' => (float) Contract::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->sum('total_amount'),
        ];
    }

    public function recentActivities(): array
    {
        return [
            'recent_properties' => Property::latest()->take(5)->get(),
            'recent_contracts' => Contract::with('client', 'property')->latest()->take(5)->get(),
            'recent_clients' => Client::latest()->take(5)->get(),
            'recent_leads' => Lead::latest()->take(5)->get(),
            'upcoming_visits' => SiteVisit::with('client', 'property', 'assignedOfficer')
                ->upcoming()->orderBy('scheduled_date')->take(5)->get(),
        ];
    }
}
