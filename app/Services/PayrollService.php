<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Str;

class PayrollService
{
    public function calculatePaye(float $taxableIncome): float
    {
        $brackets = config('payroll.paye_brackets');
        $topRate = config('payroll.paye_top_rate');
        $tax = 0;
        $previousUpper = 0;

        foreach ($brackets as [$upper, $baseTax, $rate]) {
            if ($taxableIncome <= $previousUpper) {
                break;
            }
            $amountInBracket = min($taxableIncome, $upper) - $previousUpper;
            if ($amountInBracket > 0) {
                $tax = $baseTax + ($amountInBracket * $rate);
            }
            $previousUpper = $upper;
        }

        $topBase = $brackets[count($brackets) - 1][0];
        if ($taxableIncome > $topBase) {
            $baseTax = $brackets[count($brackets) - 1][1];
            $tax = $baseTax + (($topBase - $brackets[count($brackets) - 2][0]) * $brackets[count($brackets) - 1][2]) + (($taxableIncome - $topBase) * $topRate);
        }

        return round(max(0, $tax), 2);
    }

    public function calculateNhif(float $grossPay): float
    {
        $schedule = config('payroll.nhif_schedule', []);
        $max = config('payroll.nhif_max', 50000);

        $amount = $max;
        foreach ($schedule as $limit => $rate) {
            if ($grossPay < $limit) {
                $amount = $rate;
                break;
            }
        }

        return round($amount, 2);
    }

    public function calculateNssf(float $grossPay): array
    {
        $employeeRate = config('payroll.nssf_employee_rate', 0.10);
        $employerRate = config('payroll.nssf_employer_rate', 0.10);
        $ceiling = config('payroll.nssf_ceiling', 0);

        $employee = round($grossPay * $employeeRate, 2);
        $employer = round($grossPay * $employerRate, 2);

        if ($ceiling > 0) {
            $employee = min($employee, round($ceiling * $employeeRate, 2));
            $employer = min($employer, round($ceiling * $employerRate, 2));
        }

        return ['employee' => $employee, 'employer' => $employer];
    }

    public function calculateSdl(float $grossPay): float
    {
        return round($grossPay * config('payroll.sdl_rate', 0), 2);
    }

    public function calculateWcf(float $grossPay): float
    {
        return round($grossPay * config('payroll.wcf_rate', 0), 2);
    }

    public function generatePayroll(Employee $employee, string $period): array
    {
        $basicSalary = (float) $employee->salary;
        $housing = (float) $employee->housing_allowance;
        $transport = (float) $employee->transport_allowance;
        $medical = (float) $employee->medical_allowance;
        $meal = (float) $employee->meal_allowance;
        $other = (float) $employee->other_allowances;

        $payload = $this->compute([
            'basic_salary' => $basicSalary,
            'housing_allowance' => $housing,
            'transport_allowance' => $transport,
            'medical_allowance' => $medical,
            'meal_allowance' => $meal,
            'other_allowances' => $other,
            'overtime_hours' => 0,
            'overtime_rate' => 0,
            'overtime_pay' => 0,
            'bonus' => 0,
            'commission' => 0,
            'salary_advance' => 0,
            'loan_deduction' => 0,
            'wht_tax' => null,
            'other_deductions' => 0,
        ]);

        $payload['employee_id'] = $employee->id;
        $payload['period'] = $period;
        $payload['payslip_number'] = 'PSL-' . preg_replace('/\D/', '', $period) . '-' . Str::padLeft((string) $employee->id, 4, '0');
        $payload['status'] = 'pending';

        return $payload;
    }

    /**
     * Compute a full payroll breakdown from input earnings/deductions.
     *
     * @param array $input
     * @return array
     */
    public function compute(array $input): array
    {
        $basic = (float) ($input['basic_salary'] ?? 0);
        $housing = (float) ($input['housing_allowance'] ?? 0);
        $transport = (float) ($input['transport_allowance'] ?? 0);
        $medical = (float) ($input['medical_allowance'] ?? 0);
        $meal = (float) ($input['meal_allowance'] ?? 0);
        $otherAllow = (float) ($input['other_allowances'] ?? 0);
        $overtimeHours = (float) ($input['overtime_hours'] ?? 0);
        $overtimeRate = (float) ($input['overtime_rate'] ?? 0);
        $overtimePay = (float) ($input['overtime_pay'] ?? ($overtimeHours * $overtimeRate));
        $bonus = (float) ($input['bonus'] ?? 0);
        $commission = (float) ($input['commission'] ?? 0);
        $otherDed = (float) ($input['other_deductions'] ?? 0);
        $salaryAdvance = (float) ($input['salary_advance'] ?? 0);
        $loanDeduction = (float) ($input['loan_deduction'] ?? 0);

        $allowances = $housing + $transport + $medical + $meal + $otherAllow;
        $grossPay = $basic + $allowances + $overtimePay + $bonus + $commission;

        $nssf = $this->calculateNssf($grossPay);
        $nhif = $this->calculateNhif($grossPay);
        $sdl = $this->calculateSdl($grossPay);
        $wcf = $this->calculateWcf($grossPay);

        $taxableIncome = $grossPay - $nssf['employee'];
        $paye = $this->calculatePaye(max(0, $taxableIncome));

        $allowanceWht = (float) ($input['wht_tax'] ?? round(($allowances + $bonus) * config('payroll.allowance_wht_rate', 0), 2));

        $totalDeductions = $nssf['employee'] + $nhif + $paye + $allowanceWht + $otherDed + $salaryAdvance + $loanDeduction;
        $netPay = round($grossPay - $totalDeductions, 2);
        $employerCost = round($grossPay + $nssf['employer'] + $sdl + $wcf, 2);

        return [
            'basic_salary' => $basic,
            'housing_allowance' => $housing,
            'transport_allowance' => $transport,
            'medical_allowance' => $medical,
            'meal_allowance' => $meal,
            'other_allowances' => $otherAllow,
            'overtime_hours' => $overtimeHours,
            'overtime_rate' => $overtimeRate,
            'overtime_pay' => $overtimePay,
            'bonus' => $bonus,
            'commission' => $commission,
            'gross_pay' => $grossPay,
            'nssf_employee' => $nssf['employee'],
            'nssf_employer' => $nssf['employer'],
            'nhif' => $nhif,
            'paye_tax' => $paye,
            'sdl' => $sdl,
            'wcf' => $wcf,
            'other_deductions' => $otherDed,
            'salary_advance' => $salaryAdvance,
            'loan_deduction' => $loanDeduction,
            'wht_tax' => $allowanceWht,
            'total_deductions' => $totalDeductions,
            'net_pay' => $netPay,
            'employer_cost' => $employerCost,
            'allowances' => $allowances,
            'deductions' => $totalDeductions,
            'net_salary' => $netPay,
        ];
    }
}
