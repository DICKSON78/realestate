<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Client extends Model
{
    use SoftDeletes, Notifiable, HasBranchScope;

    protected $branchScopeStrategy = 'direct';

    protected $fillable = [
        'user_id', 'branch_id', 'first_name', 'last_name', 'email', 'phone', 'country_code',
        'phone_verified_at', 'email_verified_at', 'nida_number', 'passport_number',
        'address', 'city', 'region', 'profile_photo', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'phone_verified_at' => 'datetime',
            'email_verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function notificationPreference(): MorphOne { return $this->morphOne(NotificationPreference::class, 'notifiable'); }
    public function contracts(): HasMany { return $this->hasMany(Contract::class); }
    public function reservations(): HasMany { return $this->hasMany(Reservation::class); }
    public function siteVisits(): HasMany { return $this->hasMany(SiteVisit::class); }
    public function tickets(): HasMany { return $this->hasMany(SupportTicket::class); }
    public function documents(): MorphMany { return $this->morphMany(Document::class, 'documentable'); }
    public function leads(): HasMany { return $this->hasMany(Lead::class); }
    public function inquiries(): HasMany { return $this->hasMany(Inquiry::class); }
    public function savedProperties(): HasMany { return $this->hasMany(SavedProperty::class); }
    public function routeBookings(): HasMany { return $this->hasMany(RouteBooking::class); }
    public function offers(): HasMany { return $this->hasMany(Offer::class); }

    public function getFullNameAttribute(): string { return "{$this->first_name} {$this->last_name}"; }
    public function scopeActive($q) { return $q->where('status', 'active'); }
}
