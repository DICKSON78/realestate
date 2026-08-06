<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMapSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectMapSectionController extends Controller
{
    public function store(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);

        $request->validate([
            'map_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
            'label' => 'nullable|string|max:255',
        ]);

        $path = $request->file('map_image')->store('project-maps', 'public');

        $section = $project->mapSections()->create([
            'image_path' => $path,
            'label' => $request->label ?: null,
            'corners' => $request->filled('map_corners') ? json_decode($request->map_corners, true) : null,
        ]);

        app(\App\Services\ActivityService::class)->log("Survey map section uploaded for project {$project->name}", $project);

        return back()->with('flash.success', 'Survey map section uploaded. Set its position on the map to merge it into the plan.');
    }

    public function update(Request $request, $projectId, $sectionId)
    {
        $section = ProjectMapSection::where('project_id', $projectId)->findOrFail($sectionId);

        $request->validate([
            'map_corners' => 'required|json',
            'label' => 'nullable|string|max:255',
        ]);

        $section->update([
            'corners' => json_decode($request->map_corners, true),
            'label' => $request->filled('label') ? $request->label : $section->label,
        ]);

        app(\App\Services\ActivityService::class)->log("Survey map section positioned for project {$section->project->name}", $section->project);

        return back()->with('flash.success', 'Survey map section positioned and merged into the project plan.');
    }

    public function destroy($projectId, $sectionId)
    {
        $section = ProjectMapSection::where('project_id', $projectId)->findOrFail($sectionId);
        Storage::disk('public')->delete($section->image_path);
        $section->delete();

        return back()->with('flash.success', 'Survey map section removed.');
    }
}
