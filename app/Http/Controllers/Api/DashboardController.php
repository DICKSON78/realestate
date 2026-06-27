<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard) {}

    public function executive(): JsonResponse
    {
        return response()->json([
            'stats' => $this->dashboard->executiveStats(),
            'recent' => $this->dashboard->recentActivities(),
        ]);
    }
}
