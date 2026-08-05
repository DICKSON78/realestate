<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\BlogPost;
use App\Models\Branch;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function home()
    {
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->role === 'client') return redirect('/client/dashboard');
            if ($user->branch_id && !in_array($user->role, ['super_admin', 'ceo', 'director'])) {
                return redirect('/branch/dashboard');
            }
            return redirect('/dashboard');
        }

        return Inertia::render('Public/Home', [
            'projects' => Project::with('branch')
                ->where('status', 'active')
                ->withCount('properties')
                ->latest()
                ->limit(6)
                ->get(),
            'properties' => Property::with(['images', 'propertyType', 'project.branch'])
                ->where('status', 'available')
                ->where('is_featured', true)
                ->orWhere(function ($q) {
                    $q->where('status', 'available')->where('featured_image', '!=', null);
                })
                ->latest()
                ->limit(6)
                ->get(),
            'posts' => BlogPost::published()->latest('published_at')->limit(3)->get(),
            'activities' => Activity::with('user')->recent()->get(),
        ]);
    }

    public function about()
    {
        return Inertia::render('Public/About', [
            'branches' => Branch::orderBy('name')->get(),
            'users' => User::whereIn('role', [
                'super_admin', 'ceo', 'director', 'property_manager', 'marketing_manager', 'branch_manager',
            ])->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function activities()
    {
        return Inertia::render('Public/Activities', [
            'activities' => Activity::with('user')->latest()->paginate(20),
        ]);
    }

    public function blog()
    {
        return Inertia::render('Public/Blog', [
            'posts' => BlogPost::published()->latest('published_at')->get(),
            'properties' => Property::with(['images', 'propertyType', 'project.branch'])
                ->where('status', 'available')
                ->where('is_featured', true)
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }

    public function contact()
    {
        return Inertia::render('Public/Contact', [
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }

    public function projects()
    {
        return Inertia::render('Public/Projects', [
            'projects' => Project::with('branch')
                ->withCount('properties')
                ->orderBy('created_at', 'desc')
                ->get(),
        ]);
    }

    public function projectShow($id)
    {
        $project = Project::with(['branch', 'properties' => fn ($q) => $q->with('images', 'propertyType')])
            ->findOrFail($id);

        return Inertia::render('Public/ProjectShow', [
            'project' => $project,
        ]);
    }

    public function properties(Request $request)
    {
        $query = Property::with(['images', 'propertyType', 'project.branch'])
            ->where('status', 'available');

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('region', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('ward', 'like', "%{$search}%");
            });
        }
        if ($region = $request->region) $query->where('region', $region);
        if ($type = $request->type) $query->where('category', $type);

        return Inertia::render('Public/Properties', [
            'properties' => $query->latest()->paginate(12)->withQueryString(),
            'regions' => Property::where('status', 'available')->distinct()->pluck('region')->filter()->values(),
        ]);
    }

    public function propertyShow($id)
    {
        return Inertia::render('Public/PropertyShow', [
            'property' => Property::with(['images', 'propertyType', 'project.branch'])->findOrFail($id),
        ]);
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'property_id' => 'nullable|exists:properties,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        Inquiry::create([
            'property_id' => $data['property_id'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'],
            'client_id' => auth()->check() ? auth()->user()->client?->id : null,
            'status' => 'new',
        ]);

        return redirect()->back()->with('flash.success', 'Your inquiry has been submitted. We will get back to you shortly.');
    }
}
