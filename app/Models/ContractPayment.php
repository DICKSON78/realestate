<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContractPayment extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'contract.property.project';
    protected $fillable = [
        'contract_id', 'amount', 'payment_date', 'payment_method',
        'payment_channel_id', 'bank_account_id',
        'reference_number', 'transaction_id', 'status', 'verified_at',
        'verified_by', 'notes', 'received_by',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'verified_at' => 'datetime',
            'amount' => 'decimal:2',
        ];
    }

    public function contract(): BelongsTo { return $this->belongsTo(Contract::class); }
    public function receivedBy(): BelongsTo { return $this->belongsTo(User::class, 'received_by'); }
    public function verifiedBy(): BelongsTo { return $this->belongsTo(User::class, 'verified_by'); }
    public function installments(): HasMany { return $this->hasMany(Installment::class); }
    public function channel(): BelongsTo { return $this->belongsTo(PaymentChannel::class, 'payment_channel_id'); }
    public function bankAccount(): BelongsTo { return $this->belongsTo(BankAccount::class); }
}
