<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotation extends Model
{
    use SoftDeletes, HasBranchScope;

    protected $branchScopeStrategy = 'property.project';

    protected $fillable = [
        'quotation_number', 'lead_id', 'client_id', 'property_id', 'total_amount',
        'discount', 'tax', 'grand_total', 'items', 'terms', 'valid_until',
        'status', 'created_by', 'sent_at', 'accepted_at', 'rejected_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'items' => 'json',
            'valid_until' => 'date',
            'sent_at' => 'datetime',
            'accepted_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }

    public function scopePending($q) { return $q->where('status', 'draft'); }
    public function scopeSent($q) { return $q->where('status', 'sent'); }
    public function scopeAccepted($q) { return $q->where('status', 'accepted'); }
    public function scopeExpired($q) { return $q->where('status', 'expired'); }
}
