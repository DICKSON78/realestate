<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'role', 'phone', 'nida_number', 'passport_number', 'address', 'avatar', 'is_active', 'branch_id', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, HasBranchScope;

    protected $branchScopeStrategy = 'direct';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'two_factor_enabled' => 'boolean',
        ];
    }

    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function listedProperties(): HasMany { return $this->hasMany(Property::class, 'listed_by'); }
    public function createdContracts(): HasMany { return $this->hasMany(Contract::class, 'created_by'); }
    public function approvedContracts(): HasMany { return $this->hasMany(Contract::class, 'approved_by'); }
    public function assignedLeads(): HasMany { return $this->hasMany(Lead::class, 'assigned_to'); }
    public function assignedVisits(): HasMany { return $this->hasMany(SiteVisit::class, 'assigned_officer'); }
    public function scheduledVisits(): HasMany { return $this->hasMany(SiteVisit::class, 'scheduled_by'); }
    public function assignedTickets(): HasMany { return $this->hasMany(SupportTicket::class, 'assigned_to'); }
    public function client(): HasOne { return $this->hasOne(Client::class); }
    public function clients(): HasMany { return $this->hasMany(Client::class); }
    public function employee(): HasOne { return $this->hasOne(Employee::class); }
    public function activities(): HasMany { return $this->hasMany(Activity::class); }
    public function notificationPreference(): MorphOne { return $this->morphOne(NotificationPreference::class, 'notifiable'); }
    public function auditLogs(): HasMany { return $this->hasMany(AuditLog::class); }

    public function isAdmin(): bool { return $this->hasRole('super_admin'); }
    public function isCEO(): bool { return $this->hasRole('director'); }
    public function isBranchManager(): bool { return $this->hasRole('branch_manager'); }
}
