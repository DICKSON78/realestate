<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Posho extends Model
{
    protected $table = 'posho';

    protected $fillable = [
        'employee_id', 'recipient_name', 'purpose', 'amount', 'paid_date',
        'payment_channel_id', 'status', 'paid_at', 'created_by', 'paid_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_date' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo { return $this->belongsTo(Employee::class); }
    public function channel(): BelongsTo { return $this->belongsTo(PaymentChannel::class, 'payment_channel_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function payer(): BelongsTo { return $this->belongsTo(User::class, 'paid_by'); }
}
