<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteVisit;
use App\Services\ActivityService;
use App\Services\NumberGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SiteVisitController extends Controller
{
    public function __construct(
        private NumberGeneratorService $numbers,
        private ActivityService $activity
    ) {}

    public function index(Request $request): JsonResponse
    {
        $q = SiteVisit::with('client', 'property', 'assignedOfficer');
        if ($request->status) $q->where('status', $request->status);
        if ($request->date_from) $q->whereDate('scheduled_date', '>=', $request->date_from);
        if ($request->date_to) $q->whereDate('scheduled_date', '<=', $request->date_to);
        if ($request->client_id) $q->where('client_id', $request->client_id);
        return response()->json($q->latest('scheduled_date')->paginate($request->per_page ?? 20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id', 'client_id' => 'required|exists:clients,id',
            'scheduled_date' => 'required|date', 'scheduled_time' => 'nullable|date_format:H:i',
            'assigned_officer' => 'nullable|exists:users,id', 'vehicle_assigned' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);
        $data['visit_number'] = $this->numbers->visitNumber();
        $data['scheduled_by'] = auth()->id();
        $visit = SiteVisit::create($data);
        $this->activity->log("Site visit {$visit->visit_number} scheduled for {$visit->client->full_name}", $visit);
        return response()->json($visit->load('client', 'property'), 201);
    }

    public function show(SiteVisit $visit): JsonResponse
    {
        return response()->json($visit->load(['client', 'property.images', 'assignedOfficer', 'scheduledBy']));
    }

    public function update(Request $request, SiteVisit $visit): JsonResponse
    {
        $data = $request->validate([
            'scheduled_date' => 'sometimes|date', 'scheduled_time' => 'nullable|date_format:H:i',
            'assigned_officer' => 'nullable|exists:users,id', 'vehicle_assigned' => 'nullable|string',
            'status' => 'nullable|in:requested,approved,scheduled,completed,cancelled,rescheduled',
            'notes' => 'nullable|string', 'feedback' => 'nullable|string',
            'cancellation_reason' => 'nullable|string',
        ]);
        $visit->update($data);
        return response()->json($visit);
    }

    public function checkIn(Request $request, SiteVisit $visit): JsonResponse
    {
        $data = $request->validate(['gps_latitude' => 'required|numeric', 'gps_longitude' => 'required|numeric']);
        $visit->update(['gps_latitude' => $data['gps_latitude'], 'gps_longitude' => $data['gps_longitude'], 'checked_in_at' => now()]);
        return response()->json($visit);
    }

    public function complete(Request $request, SiteVisit $visit): JsonResponse
    {
        $data = $request->validate(['feedback' => 'nullable|string', 'photos' => 'nullable|array']);
        $visit->update(array_merge($data, ['status' => 'completed']));
        $this->activity->log("Site visit {$visit->visit_number} completed", $visit);
        return response()->json($visit);
    }

    public function upcoming(): JsonResponse
    {
        return response()->json(SiteVisit::with('client', 'property')->upcoming()->orderBy('scheduled_date')->get());
    }
}
