<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offer extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'property.project';

    protected $fillable = [
        'property_id', 'client_id', 'offered_price', 'status',
        'counter_price', 'agent_notes', 'client_notes',
        'responded_by', 'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'offered_price' => 'decimal:2',
            'counter_price' => 'decimal:2',
            'responded_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}
