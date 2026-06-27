<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ScopeBranchData
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->branch_id && $user->branch_id !== 1 && !in_array($user->role, ['super_admin', 'ceo', 'director'])) {
            $request->attributes->set('branch_id', $user->branch_id);
            $request->attributes->set('scope_branch', true);
        } else {
            $request->attributes->set('scope_branch', false);
        }

        return $next($request);
    }
}
