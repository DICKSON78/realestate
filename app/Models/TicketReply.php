<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketReply extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'ticket.client';

    protected $fillable = ['support_ticket_id', 'user_id', 'message', 'attachments'];
    protected function casts(): array { return ['attachments' => 'json']; }
    public function ticket(): BelongsTo { return $this->belongsTo(SupportTicket::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
