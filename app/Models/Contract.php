<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use SoftDeletes, HasBranchScope;

    protected $branchScopeStrategy = 'property.project';

    protected $fillable = [
        'contract_number', 'property_id', 'client_id', 'quotation_id', 'reservation_id',
        'type', 'status', 'start_date', 'end_date', 'total_amount', 'deposit_amount',
        'payment_terms', 'terms_and_conditions', 'notes',
        'signed_by_owner', 'signed_by_client', 'owner_signature_path', 'client_signature_path',
        'signed_date', 'approved_by', 'approved_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'payment_terms' => 'json',
            'start_date' => 'date',
            'end_date' => 'date',
            'signed_date' => 'datetime',
            'approved_at' => 'datetime',
            'signed_by_owner' => 'boolean',
            'signed_by_client' => 'boolean',
            'total_amount' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
        ];
    }

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function quotation(): BelongsTo { return $this->belongsTo(Quotation::class); }
    public function reservation(): BelongsTo { return $this->belongsTo(Reservation::class); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function approvedBy(): BelongsTo { return $this->belongsTo(User::class, 'approved_by'); }
    public function payments(): HasMany { return $this->hasMany(ContractPayment::class); }
    public function installmentPlan(): HasOne { return $this->hasOne(InstallmentPlan::class); }
    public function documents(): MorphMany { return $this->morphMany(Document::class, 'documentable'); }

    public function getTotalPaidAttribute(): float { return (float) $this->payments()->where('status', 'verified')->sum('amount'); }
    public function getBalanceAttribute(): float { return max(0, (float) ($this->total_amount - $this->total_paid)); }
    public function scopeActive($q) { return $q->where('status', 'active'); }
    public function scopePendingApproval($q) { return $q->where('status', 'pending_approval'); }
}
