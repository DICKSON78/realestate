<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InstallmentPlan extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'contract.property.project';
    protected $fillable = [
        'contract_id', 'down_payment', 'number_of_installments',
        'installment_amount', 'frequency', 'start_date', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'down_payment' => 'decimal:2',
            'installment_amount' => 'decimal:2',
        ];
    }

    public function contract(): BelongsTo { return $this->belongsTo(Contract::class); }
    public function installments(): HasMany { return $this->hasMany(Installment::class); }

    public function getTotalAmountAttribute(): float { return $this->down_payment + ($this->installment_amount * $this->number_of_installments); }
    public function getTotalPaidAttribute(): float { return (float) $this->installments()->where('status', 'paid')->sum('paid_amount'); }
}
