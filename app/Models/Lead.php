<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use SoftDeletes, HasBranchScope;

    protected $branchScopeStrategy = 'assignedTo';

    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'source', 'stage',
        'assigned_to', 'notes', 'budget_min', 'budget_max', 'preferred_region', 'property_interests',
    ];

    protected function casts(): array
    {
        return [
            'budget_min' => 'decimal:2',
            'budget_max' => 'decimal:2',
            'property_interests' => 'json',
        ];
    }

    public function assignedTo(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function getFullNameAttribute(): string { return "{$this->first_name} {$this->last_name}"; }
}
