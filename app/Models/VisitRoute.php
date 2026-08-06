<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisitRoute extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'direct';

    protected $fillable = [
        'property_id', 'branch_id', 'title', 'scheduled_date', 'scheduled_time',
        'pickup_point', 'pickup_time', 'capacity', 'booked_count', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date:Y-m-d',
            'scheduled_time' => 'datetime',
            'pickup_time' => 'datetime',
            'capacity' => 'integer',
            'booked_count' => 'integer',
        ];
    }

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function bookings(): HasMany { return $this->hasMany(RouteBooking::class); }

    public function getAvailableSpotsAttribute(): int { return max(0, $this->capacity - $this->booked_count); }
    public function getIsFullAttribute(): bool { return $this->booked_count >= $this->capacity; }
    public function scopeAvailable($q) { return $q->where('status', 'scheduled')->whereColumn('booked_count', '<', 'capacity'); }
}
