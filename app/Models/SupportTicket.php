<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupportTicket extends Model
{
    use SoftDeletes, HasBranchScope;

    protected $branchScopeStrategy = 'client';

    protected $fillable = [
        'ticket_number', 'client_id', 'subject', 'description',
        'priority', 'status', 'assigned_to', 'resolved_at',
    ];

    protected function casts(): array { return ['resolved_at' => 'datetime']; }

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function assignedTo(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function replies(): HasMany { return $this->hasMany(TicketReply::class); }
}
