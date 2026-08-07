<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'employee';
    protected $fillable = [
        'employee_id', 'period', 'payslip_number',
        'basic_salary', 'housing_allowance', 'transport_allowance',
        'medical_allowance', 'meal_allowance', 'other_allowances',
        'overtime_hours', 'overtime_rate', 'overtime_pay',
        'bonus', 'commission',
        'gross_pay',
        'nssf_employee', 'nssf_employer', 'nhif', 'paye_tax',
        'sdl', 'wcf',
        'other_deductions', 'salary_advance', 'loan_deduction', 'wht_tax', 'total_deductions',
        'net_pay', 'employer_cost',
        'allowances', 'deductions', 'net_salary',
        'status', 'paid_at', 'payment_method', 'payment_channel_id', 'bank_account_id', 'payment_reference', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2',
            'housing_allowance' => 'decimal:2',
            'transport_allowance' => 'decimal:2',
            'medical_allowance' => 'decimal:2',
            'meal_allowance' => 'decimal:2',
            'other_allowances' => 'decimal:2',
            'overtime_hours' => 'decimal:2',
            'overtime_rate' => 'decimal:2',
            'overtime_pay' => 'decimal:2',
            'bonus' => 'decimal:2',
            'commission' => 'decimal:2',
            'gross_pay' => 'decimal:2',
            'nssf_employee' => 'decimal:2',
            'nssf_employer' => 'decimal:2',
            'nhif' => 'decimal:2',
            'paye_tax' => 'decimal:2',
            'sdl' => 'decimal:2',
            'wcf' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'salary_advance' => 'decimal:2',
            'loan_deduction' => 'decimal:2',
            'wht_tax' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'net_pay' => 'decimal:2',
            'employer_cost' => 'decimal:2',
            'allowances' => 'decimal:2',
            'deductions' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo { return $this->belongsTo(Employee::class); }
    public function channel(): BelongsTo { return $this->belongsTo(PaymentChannel::class, 'payment_channel_id'); }
    public function bankAccount(): BelongsTo { return $this->belongsTo(BankAccount::class); }
}
