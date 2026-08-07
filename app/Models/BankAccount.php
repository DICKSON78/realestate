<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankAccount extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'direct';

    protected $fillable = [
        'bank_name', 'account_name', 'account_number', 'account_type',
        'branch_name', 'currency', 'opening_balance', 'chart_account_id',
        'is_active', 'branch_id', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function chartAccount(): BelongsTo { return $this->belongsTo(ChartOfAccount::class, 'chart_account_id'); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function channels(): HasMany { return $this->hasMany(PaymentChannel::class); }
    public function statements(): HasMany { return $this->hasMany(BankStatement::class); }
    public function contractPayments(): HasMany { return $this->hasMany(ContractPayment::class); }
    public function expenses(): HasMany { return $this->hasMany(Expense::class); }
    public function payrolls(): HasMany { return $this->hasMany(Payroll::class); }
}
