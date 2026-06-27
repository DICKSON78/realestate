<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Database\Seeder;

class PayrollSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::where('status', 'active')->get();
        $currentPeriod = now()->format('Y-m');
        $lastPeriod = now()->subMonth()->format('Y-m');

        foreach ([$lastPeriod, $currentPeriod] as $period) {
            foreach ($employees as $employee) {
                $allowances = $employee->salary * 0.1;
                $deductions = $employee->salary * 0.05;
                $netSalary = $employee->salary + $allowances - $deductions;
                $isPaid = $period !== $currentPeriod;

                Payroll::create([
                    'employee_id' => $employee->id,
                    'period' => $period,
                    'basic_salary' => $employee->salary,
                    'allowances' => $allowances,
                    'deductions' => $deductions,
                    'net_salary' => $netSalary,
                    'status' => $isPaid ? 'paid' : 'pending',
                    'paid_at' => $isPaid ? now()->subDays(rand(1, 10)) : null,
                ]);
            }
        }
    }
}
