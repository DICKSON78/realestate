<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Commission extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'employee';
    protected $fillable = [
        'employee_id', 'deal_type', 'deal_id', 'commission_rate',
        'commission_amount', 'status', 'paid_at', 'approved_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'commission_rate' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo { return $this->belongsTo(Employee::class); }
    public function deal(): MorphTo { return $this->morphTo(); }
    public function approvedBy(): BelongsTo { return $this->belongsTo(User::class, 'approved_by'); }

    public function scopePending($q) { return $q->where('status', 'pending'); }
    public function scopePaid($q) { return $q->where('status', 'paid'); }
}
