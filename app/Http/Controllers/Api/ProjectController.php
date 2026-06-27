<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Project::withCount('properties')->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'description' => 'nullable|string',
            'region' => 'required|string', 'district' => 'required|string', 'ward' => 'nullable|string',
            'branch_id' => 'nullable|exists:branches,id',
            'status' => 'nullable|in:active,completed,paused,cancelled',
            'start_date' => 'nullable|date', 'end_date' => 'nullable|date|after:start_date',
            'coordinates' => 'nullable|array',
        ]);
        $data['slug'] = \Illuminate\Support\Str::slug($data['name'] . '-' . \Illuminate\Support\Str::random(4));

        return response()->json(Project::create($data), 201);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json($project->load(['properties.images', 'branch']));
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255', 'description' => 'nullable|string',
            'region' => 'sometimes|string', 'district' => 'sometimes|string', 'ward' => 'nullable|string',
            'branch_id' => 'nullable|exists:branches,id',
            'status' => 'nullable|in:active,completed,paused,cancelled',
            'start_date' => 'nullable|date', 'end_date' => 'nullable|date|after:start_date',
        ]);
        $project->update($data);
        return response()->json($project);
    }

    public function stats(Project $project): JsonResponse
    {
        return response()->json([
            'total_plots' => $project->total_plots,
            'sold_plots' => $project->sold_plots,
            'available_plots' => $project->available_plots,
            'revenue' => $project->revenue,
        ]);
    }
}
