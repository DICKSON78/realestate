<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MobileMoneyTransaction extends Model
{
    protected $fillable = [
        'payable_type', 'payable_id', 'provider', 'transaction_id', 'phone',
        'amount', 'reference', 'checkout_request_id', 'description', 'status', 'response',
        'result_code', 'result_description', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'completed_at' => 'datetime',
        ];
    }

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopePending($q) { return $q->where('status', 'pending'); }
    public function scopeSuccess($q) { return $q->where('status', 'success'); }
}
