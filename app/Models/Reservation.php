<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Model
{
    use SoftDeletes, HasBranchScope;

    protected $branchScopeStrategy = 'property.project';

    protected $fillable = [
        'reservation_number', 'property_id', 'client_id', 'quotation_id',
        'reservation_fee', 'paid_amount', 'status', 'expires_at', 'confirmed_at',
        'cancelled_at', 'cancellation_reason', 'certificate_path', 'notes', 'processed_by',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'reservation_fee' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function quotation(): BelongsTo { return $this->belongsTo(Quotation::class); }
    public function processedBy(): BelongsTo { return $this->belongsTo(User::class, 'processed_by'); }

    public function scopePending($q) { return $q->where('status', 'pending'); }
    public function scopeConfirmed($q) { return $q->where('status', 'confirmed'); }
    public function scopeExpired($q) { return $q->where('status', 'expired'); }
}
