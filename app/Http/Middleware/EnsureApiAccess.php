<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiAccess
{
    private array $staffRoles = [
        'super_admin', 'ceo', 'director', 'legal_officer', 'accountant',
        'customer_support', 'marketing_manager', 'property_manager',
        'branch_manager', 'sales_officer', 'sales_manager', 'agent',
        'site_officer', 'receptionist', 'inspector', 'valuer', 'surveyor',
    ];

    private array $adminOnly = [
        'api/users',
    ];

    private array $financeOnly = [
        'api/payments',
        'api/reports',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, $this->staffRoles)) {
            abort(403, 'Forbidden.');
        }

        $path = strtolower($request->path());

        foreach ($this->adminOnly as $prefix) {
            if (str_starts_with($path, $prefix) && !in_array($user->role, ['super_admin', 'ceo', 'director'])) {
                abort(403, 'Forbidden.');
            }
        }

        foreach ($this->financeOnly as $prefix) {
            if (str_starts_with($path, $prefix) && !in_array($user->role, ['super_admin', 'ceo', 'director', 'accountant', 'branch_manager', 'marketing_manager'])) {
                abort(403, 'Forbidden.');
            }
        }

        return $next($request);
    }
}
