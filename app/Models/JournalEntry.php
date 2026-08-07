<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'direct';

    protected $fillable = [
        'entry_number', 'date', 'description', 'type', 'branch_id',
        'reference_type', 'reference_id', 'created_by', 'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function items()
    {
        return $this->hasMany(JournalEntryItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
