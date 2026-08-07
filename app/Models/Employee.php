<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes, HasBranchScope;

    protected $branchScopeStrategy = 'direct';

    protected $fillable = [
        'employee_number', 'user_id', 'branch_id', 'first_name', 'last_name',
        'email', 'phone', 'department', 'position', 'hire_date', 'salary', 'status',
        'annual_leave_days', 'sick_leave_days',
        'tin', 'nssf_number', 'nhif_number',
        'bank_name', 'bank_account_name', 'bank_account_number', 'bank_branch',
        'housing_allowance', 'transport_allowance', 'medical_allowance', 'meal_allowance', 'other_allowances',
    ];

    protected function casts(): array
    {
        return [
            'salary' => 'decimal:2',
            'housing_allowance' => 'decimal:2',
            'transport_allowance' => 'decimal:2',
            'medical_allowance' => 'decimal:2',
            'meal_allowance' => 'decimal:2',
            'other_allowances' => 'decimal:2',
            'hire_date' => 'date',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function attendanceRecords(): HasMany { return $this->hasMany(AttendanceRecord::class); }
    public function leaveRequests(): HasMany { return $this->hasMany(LeaveRequest::class); }
    public function payrolls(): HasMany { return $this->hasMany(Payroll::class); }
    public function documents(): MorphMany { return $this->morphMany(Document::class, 'documentable'); }

    public function getFullNameAttribute(): string { return "{$this->first_name} {$this->last_name}"; }
    public function getUsedAnnualLeaveAttribute(): int
    {
        return $this->leaveRequests()
            ->where('type', 'annual')
            ->whereIn('status', ['approved'])
            ->get()
            ->sum(fn($l) => $l->start_date->diffInDays($l->end_date) + 1);
    }
    public function getUsedSickLeaveAttribute(): int
    {
        return $this->leaveRequests()
            ->where('type', 'sick')
            ->whereIn('status', ['approved'])
            ->get()
            ->sum(fn($l) => $l->start_date->diffInDays($l->end_date) + 1);
    }
    public function getRemainingAnnualLeaveAttribute(): int
    {
        return max(0, $this->annual_leave_days - $this->used_annual_leave);
    }
    public function getRemainingSickLeaveAttribute(): int
    {
        return max(0, $this->sick_leave_days - $this->used_sick_leave);
    }
}
