<?php

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    private array $staffRoles = [
        'super_admin', 'ceo', 'director', 'branch_manager', 'sales_manager',
        'agent', 'sales_officer', 'site_officer', 'receptionist', 'accountant',
        'marketing_manager', 'legal_officer', 'property_manager', 'inspector',
        'valuer', 'customer_support', 'surveyor',
    ];

    private array $positionMap = [
        'super_admin' => 'System Administrator',
        'ceo' => 'Chief Executive Officer',
        'director' => 'Director',
        'branch_manager' => 'Branch Manager',
        'sales_manager' => 'Sales Manager',
        'sales_officer' => 'Sales Officer',
        'agent' => 'Sales Agent',
        'site_officer' => 'Site Officer',
        'receptionist' => 'Receptionist',
        'accountant' => 'Accountant',
        'marketing_manager' => 'Marketing Manager',
        'legal_officer' => 'Legal Officer',
        'property_manager' => 'Property Manager',
        'inspector' => 'Inspector',
        'valuer' => 'Valuer',
        'customer_support' => 'Customer Support',
        'surveyor' => 'Surveyor',
    ];

    public function up(): void
    {
        Role::firstOrCreate(['name' => 'surveyor', 'guard_name' => 'web']);

        $existingUserIds = Employee::whereNotNull('user_id')->pluck('user_id');

        User::query()
            ->whereIn('role', $this->staffRoles)
            ->whereNotIn('id', $existingUserIds)
            ->get()
            ->each(function (User $user) {
                $parts = preg_split('/\s+/', trim((string) $user->name));
                $firstName = $parts[0] ?? 'Staff';
                $lastName = count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : '';

                Employee::create([
                    'employee_number' => 'EMP-' . strtoupper(substr(md5('emp-' . $user->id), 0, 6)),
                    'user_id' => $user->id,
                    'branch_id' => $user->branch_id,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'department' => 'Operations',
                    'position' => $this->positionMap[$user->role] ?? ucwords(str_replace('_', ' ', $user->role)),
                    'hire_date' => $user->created_at?->toDateString() ?? now()->toDateString(),
                    'salary' => 0,
                    'status' => 'active',
                ]);
            });
    }

    public function down(): void
    {
        // Intentionally empty: role and employee records are safe to keep.
    }
};
