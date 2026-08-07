<?php

namespace App\Http\Middleware;

use App\Models\Activity;
use App\Models\Branch;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user() ? $request->user()->load('branch') : null,
            ],
            'publicBranches' => Branch::orderBy('name')->get(),
            'flash' => [
                'success' => $request->session()->get('flash.success'),
                'error' => $request->session()->get('flash.error'),
            ],
            'notifications' => $request->user()
                ? Activity::when(
                    $request->user()->branch_id && !in_array($request->user()->role, ['super_admin', 'ceo', 'director']),
                    fn ($q) => $q->where('branch_id', $request->user()->branch_id)
                )->latest()->take(3)->get()
                : [],
        ]);
    }
}
