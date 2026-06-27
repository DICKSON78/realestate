<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SiteVisit extends Model
{
    use SoftDeletes, HasBranchScope;

    protected $branchScopeStrategy = 'property.project';

    protected $fillable = [
        'visit_number', 'property_id', 'client_id', 'assigned_officer', 'scheduled_by',
        'scheduled_date', 'scheduled_time', 'vehicle_assigned', 'status',
        'notes', 'feedback', 'photos', 'gps_latitude', 'gps_longitude',
        'checked_in_at', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'scheduled_time' => 'datetime',
            'checked_in_at' => 'datetime',
            'photos' => 'json',
        ];
    }

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function assignedOfficer(): BelongsTo { return $this->belongsTo(User::class, 'assigned_officer'); }
    public function scheduledBy(): BelongsTo { return $this->belongsTo(User::class, 'scheduled_by'); }

    public function scopeScheduled($q) { return $q->where('status', 'scheduled'); }
    public function scopeUpcoming($q) { return $q->whereDate('scheduled_date', '>=', today())->whereIn('status', ['scheduled', 'approved']); }
}
