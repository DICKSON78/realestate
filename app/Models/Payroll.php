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
        'employee_id', 'period',
        'basic_salary', 'housing_allowance', 'transport_allowance',
        'medical_allowance', 'meal_allowance', 'other_allowances',
        'gross_pay',
        'nssf_employee', 'nssf_employer', 'nhif', 'paye_tax',
        'other_deductions', 'total_deductions',
        'net_pay',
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
            'gross_pay' => 'decimal:2',
            'nssf_employee' => 'decimal:2',
            'nssf_employer' => 'decimal:2',
            'nhif' => 'decimal:2',
            'paye_tax' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'net_pay' => 'decimal:2',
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
