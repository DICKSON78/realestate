<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = Lead::with('assignedTo');
        if ($request->stage) $q->where('stage', $request->stage);
        if ($request->source) $q->where('source', $request->source);
        if ($request->assigned_to) $q->where('assigned_to', $request->assigned_to);
        if ($request->search) $q->where(function($q) use ($request) { $q->where('first_name', 'like', "%{$request->search}%")->orWhere('last_name', 'like', "%{$request->search}%")->orWhere('phone', 'like', "%{$request->search}%"); });
        return response()->json($q->latest()->paginate($request->per_page ?? 20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255', 'last_name' => 'required|string|max:255',
            'email' => 'nullable|email', 'phone' => 'required|string',
            'source' => 'nullable|in:website,social_media,referral,walk_in,call,other',
            'assigned_to' => 'nullable|exists:users,id',
            'notes' => 'nullable|string', 'budget_min' => 'nullable|numeric', 'budget_max' => 'nullable|numeric',
            'preferred_region' => 'nullable|string', 'property_interests' => 'nullable|array',
        ]);
        return response()->json(Lead::create($data), 201);
    }

    public function show(Lead $lead): JsonResponse
    {
        return response()->json($lead->load('assignedTo'));
    }

    public function update(Request $request, Lead $lead): JsonResponse
    {
        $data = $request->validate([
            'stage' => 'nullable|in:new,contacted,interested,site_visit_scheduled,negotiating,reserved,sold,lost',
            'assigned_to' => 'nullable|exists:users,id', 'notes' => 'nullable|string',
            'budget_min' => 'nullable|numeric', 'budget_max' => 'nullable|numeric',
        ]);
        $lead->update($data);
        return response()->json($lead);
    }

    public function pipeline(): JsonResponse
    {
        $stages = ['new', 'contacted', 'interested', 'site_visit_scheduled', 'negotiating', 'reserved', 'sold', 'lost'];
        $pipeline = [];
        foreach ($stages as $stage) {
            $pipeline[$stage] = Lead::where('stage', $stage)->count();
        }
        return response()->json($pipeline);
    }
}
