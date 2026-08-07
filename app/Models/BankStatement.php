<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankStatement extends Model
{
    protected $fillable = [
        'bank_account_id', 'statement_month', 'statement_date',
        'opening_balance', 'closing_balance', 'total_lines', 'matched_lines',
        'status', 'file_path', 'uploaded_by', 'reconciled_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'statement_date' => 'date',
            'opening_balance' => 'decimal:2',
            'closing_balance' => 'decimal:2',
            'reconciled_at' => 'datetime',
        ];
    }

    public function bankAccount(): BelongsTo { return $this->belongsTo(BankAccount::class); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function lines(): HasMany { return $this->hasMany(BankStatementLine::class); }
}
