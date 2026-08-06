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

        $globalRoles = ['super_admin', 'ceo', 'director', 'accountant', 'legal_officer', 'marketing_manager', 'sales_manager'];

        if ($user && $user->branch_id && !in_array($user->role, $globalRoles) && $user->role !== 'client') {
            $request->attributes->set('branch_id', $user->branch_id);
            $request->attributes->set('scope_branch', true);
        } else {
            $request->attributes->set('scope_branch', false);
        }

        return $next($request);
    }
}
