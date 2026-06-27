<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Installment extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'installmentPlan.contract';
    protected $fillable = [
        'installment_plan_id', 'installment_number', 'amount', 'due_date',
        'paid_amount', 'paid_date', 'status', 'payment_id', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_date' => 'date',
            'amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function installmentPlan(): BelongsTo { return $this->belongsTo(InstallmentPlan::class); }
    public function payment(): BelongsTo { return $this->belongsTo(ContractPayment::class); }
}
