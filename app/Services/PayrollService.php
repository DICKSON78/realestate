<?php

namespace App\Services;

use App\Models\Employee;

class PayrollService
{
    const NSSF_EMPLOYEE_RATE = 0.10;
    const NSSF_EMPLOYER_RATE = 0.10;
    const NSSF_MAX_CONTRIBUTION = 18000;

    public function calculatePaye(float $taxableIncome): float
    {
        // Tanzania PAYE brackets 2024/2025
        $brackets = [
            [270000, 0, 0.00],
            [520000, 0, 0.09],
            [760000, 22500, 0.20],
            [1000000, 70500, 0.25],
        ];

        $tax = 0;
        $previousUpper = 0;

        foreach ($brackets as [$upper, $baseTax, $rate]) {
            if ($taxableIncome > $previousUpper) {
                $amountInBracket = min($taxableIncome, $upper) - $previousUpper;
                if ($amountInBracket > 0) {
                    $tax = $baseTax + ($amountInBracket * $rate);
                }
            }
            $previousUpper = $upper;
        }

        if ($taxableIncome > 1000000) {
            $tax += ($taxableIncome - 1000000) * 0.30;
        }

        return round($tax, 2);
    }

    public function calculateNhif(float $basicSalary): float
    {
        // Tanzania NHIF rates
        return match (true) {
            $basicSalary < 100000 => 5000,
            $basicSalary < 200000 => 8000,
            $basicSalary < 300000 => 12000,
            $basicSalary < 400000 => 16000,
            $basicSalary < 500000 => 20000,
            $basicSalary < 600000 => 24000,
            $basicSalary < 700000 => 28000,
            $basicSalary < 800000 => 32000,
            $basicSalary < 900000 => 36000,
            $basicSalary < 1000000 => 40000,
            default => 50000,
        };
    }

    public function calculateNssf(float $basicSalary): array
    {
        $employee = round(min($basicSalary * self::NSSF_EMPLOYEE_RATE, self::NSSF_MAX_CONTRIBUTION), 2);
        $employer = round(min($basicSalary * self::NSSF_EMPLOYER_RATE, self::NSSF_MAX_CONTRIBUTION), 2);
        return ['employee' => $employee, 'employer' => $employer];
    }

    public function generatePayroll(Employee $employee, string $period): array
    {
        $basicSalary = (float) $employee->salary;
        $housing = (float) $employee->housing_allowance;
        $transport = (float) $employee->transport_allowance;
        $medical = (float) $employee->medical_allowance;
        $meal = (float) $employee->meal_allowance;
        $other = (float) $employee->other_allowances;

        $grossPay = $basicSalary + $housing + $transport + $medical + $meal + $other;

        $nssf = $this->calculateNssf($basicSalary);
        $nhif = $this->calculateNhif($basicSalary);
        $taxableIncome = $grossPay - $nssf['employee'];
        $paye = $this->calculatePaye(max(0, $taxableIncome));

        $totalDeductions = $nssf['employee'] + $nhif + $paye;
        $netPay = round($grossPay - $totalDeductions, 2);

        return [
            'employee_id' => $employee->id,
            'period' => $period,
            'basic_salary' => $basicSalary,
            'housing_allowance' => $housing,
            'transport_allowance' => $transport,
            'medical_allowance' => $medical,
            'meal_allowance' => $meal,
            'other_allowances' => $other,
            'gross_pay' => $grossPay,
            'nssf_employee' => $nssf['employee'],
            'nssf_employer' => $nssf['employer'],
            'nhif' => $nhif,
            'paye_tax' => $paye,
            'other_deductions' => 0,
            'total_deductions' => $totalDeductions,
            'net_pay' => $netPay,
            'allowances' => $housing + $transport + $medical + $meal + $other,
            'deductions' => $totalDeductions,
            'net_salary' => $netPay,
            'status' => 'pending',
        ];
    }
}
