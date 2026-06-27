<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Branch;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::pluck('id')->toArray();

        $employees = [
            ['employee_number' => 'EMP-001', 'user_id' => 1, 'first_name' => 'Super', 'last_name' => 'Admin', 'email' => 'admin@rems.co.tz', 'phone' => '+255712111001', 'department' => 'Management', 'position' => 'System Administrator', 'branch_id' => 1, 'salary' => 5000000],
            ['employee_number' => 'EMP-002', 'user_id' => 2, 'first_name' => 'Juma', 'last_name' => 'Mwinyi', 'email' => 'ceo@rems.co.tz', 'phone' => '+255712111002', 'department' => 'Management', 'position' => 'Chief Executive Officer', 'branch_id' => 1, 'salary' => 8000000],
            ['employee_number' => 'EMP-003', 'user_id' => 3, 'first_name' => 'Asha', 'last_name' => 'Mohamed', 'email' => 'juma@rems.co.tz', 'phone' => '+255712111003', 'department' => 'Sales', 'position' => 'Branch Manager', 'branch_id' => 2, 'salary' => 3500000],
            ['employee_number' => 'EMP-004', 'user_id' => 4, 'first_name' => 'Baraka', 'last_name' => 'Mushi', 'email' => 'asha@rems.co.tz', 'phone' => '+255712111004', 'department' => 'Sales', 'position' => 'Sales Officer', 'branch_id' => 2, 'salary' => 2000000],
            ['employee_number' => 'EMP-005', 'user_id' => 5, 'first_name' => 'Grace', 'last_name' => 'Lema', 'email' => 'baraka@rems.co.tz', 'phone' => '+255712111005', 'department' => 'Operations', 'position' => 'Site Officer', 'branch_id' => 5, 'salary' => 2200000],
            ['employee_number' => 'EMP-006', 'user_id' => 6, 'first_name' => 'Hussein', 'last_name' => 'Ali', 'email' => 'grace@rems.co.tz', 'phone' => '+255712111006', 'department' => 'Legal', 'position' => 'Legal Officer', 'branch_id' => 1, 'salary' => 3000000],
            ['employee_number' => 'EMP-007', 'user_id' => 7, 'first_name' => 'Neema', 'last_name' => 'Joseph', 'email' => 'hussein@rems.co.tz', 'phone' => '+255712111007', 'department' => 'Finance', 'position' => 'Accountant', 'branch_id' => 1, 'salary' => 2800000],
            ['employee_number' => 'EMP-008', 'user_id' => 8, 'first_name' => 'Sarah', 'last_name' => 'John', 'email' => 'neema@rems.co.tz', 'phone' => '+255712111008', 'department' => 'Support', 'position' => 'Customer Support', 'branch_id' => 1, 'salary' => 1800000],
            ['employee_number' => 'EMP-009', 'user_id' => null, 'first_name' => 'Michael', 'last_name' => 'Masanja', 'email' => 'michael@rems.co.tz', 'phone' => '+255712111009', 'department' => 'Sales', 'position' => 'Sales Agent', 'branch_id' => 3, 'salary' => 1500000],
            ['employee_number' => 'EMP-010', 'user_id' => null, 'first_name' => 'Amina', 'last_name' => 'Salum', 'email' => 'amina@rems.co.tz', 'phone' => '+255712111010', 'department' => 'Marketing', 'position' => 'Marketing Officer', 'branch_id' => 4, 'salary' => 1900000],
            ['employee_number' => 'EMP-011', 'user_id' => null, 'first_name' => 'David', 'last_name' => 'Mugisha', 'email' => 'david@rems.co.tz', 'phone' => '+255712111011', 'department' => 'Finance', 'position' => 'Finance Officer', 'branch_id' => 6, 'salary' => 2500000],
            ['employee_number' => 'EMP-012', 'user_id' => null, 'first_name' => 'Mariam', 'last_name' => 'Kassim', 'email' => 'mariam@rems.co.tz', 'phone' => '+255712111012', 'department' => 'HR', 'position' => 'HR Officer', 'branch_id' => 1, 'salary' => 2300000],
        ];

        foreach ($employees as $emp) {
            $branchId = $emp['branch_id'] ?? $branches[array_rand($branches)];
            Employee::create(array_merge($emp, [
                'branch_id' => $branchId,
                'hire_date' => now()->subMonths(rand(3, 24)),
                'status' => 'active',
            ]));
        }
    }
}
