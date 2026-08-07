<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankStatementLine extends Model
{
    protected $fillable = [
        'bank_statement_id', 'transaction_date', 'description', 'reference',
        'debit', 'credit', 'balance', 'status',
        'matchable_type', 'matchable_id', 'matched_at',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'debit' => 'decimal:2',
            'credit' => 'decimal:2',
            'balance' => 'decimal:2',
            'matched_at' => 'datetime',
        ];
    }

    public function bankStatement(): BelongsTo { return $this->belongsTo(BankStatement::class); }
    public function matchable(): BelongsTo { return $this->morphTo(); }
}
