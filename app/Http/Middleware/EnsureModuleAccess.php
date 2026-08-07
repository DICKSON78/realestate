<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleAccess
{
    private array $staffRoles = [
        'super_admin', 'ceo', 'director', 'legal_officer', 'accountant',
        'customer_support', 'marketing_manager', 'property_manager',
        'branch_manager', 'sales_officer', 'sales_manager', 'agent',
        'site_officer', 'receptionist', 'inspector', 'valuer', 'surveyor',
    ];

    private array $accessMap = [
        '/hr' => ['super_admin', 'ceo', 'director', 'branch_manager'],
        '/accounting' => ['super_admin', 'ceo', 'director', 'accountant', 'branch_manager'],
        '/reports' => ['super_admin', 'ceo', 'director', 'accountant', 'branch_manager', 'marketing_manager'],
        '/expenses' => ['super_admin', 'ceo', 'director', 'accountant', 'branch_manager'],
        '/commissions' => ['super_admin', 'ceo', 'director', 'accountant', 'branch_manager', 'sales_manager', 'marketing_manager'],
        '/settings/users' => ['super_admin', 'ceo', 'director'],
        '/settings/roles' => ['super_admin', 'ceo', 'director'],
        '/settings/notifications' => ['super_admin', 'ceo', 'director'],
        '/settings/whatsapp' => ['super_admin', 'ceo', 'director'],
        '/settings/banks' => ['super_admin', 'ceo', 'director', 'accountant', 'branch_manager'],
        '/settings/channels' => ['super_admin', 'ceo', 'director', 'accountant', 'branch_manager'],
        '/finance' => ['super_admin', 'ceo', 'director', 'accountant', 'branch_manager'],
        '/payments' => ['super_admin', 'ceo', 'director', 'accountant', 'branch_manager'],
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || !in_array($user->role, $this->staffRoles)) {
            abort(403, 'Unauthorized access.');
        }

        $path = '/' . trim($request->path(), '/');

        // Profile is available to all staff
        if (str_starts_with($path, '/settings/profile')) {
            return $next($request);
        }

        foreach ($this->accessMap as $prefix => $roles) {
            if (str_starts_with($path, $prefix) && !in_array($user->role, $roles)) {
                abort(403, 'You do not have permission to access this module.');
            }
        }

        return $next($request);
    }
}
