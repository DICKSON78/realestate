<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteBooking extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'visitRoute.property.project';

    protected $fillable = [
        'visit_route_id', 'client_id', 'ticket_number', 'status', 'notes',
    ];

    public function visitRoute(): BelongsTo { return $this->belongsTo(VisitRoute::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
}
