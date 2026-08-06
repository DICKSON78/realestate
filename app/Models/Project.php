<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes, HasBranchScope;

    protected $branchScopeStrategy = 'direct';

    protected $fillable = [
        'name', 'slug', 'description', 'region', 'district', 'ward',
        'branch_id', 'status', 'start_date', 'end_date', 'coordinates',
        'is_featured', 'map_image_path', 'map_corners',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'coordinates' => 'json',
            'map_corners' => 'json',
            'is_featured' => 'boolean',
        ];
    }

    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function properties(): HasMany { return $this->hasMany(Property::class); }
    public function assignments(): HasMany { return $this->hasMany(\App\Models\ProjectAssignment::class); }
    public function agents(): HasMany { return $this->hasMany(\App\Models\ProjectAssignment::class)->with('employee'); }
    public function mapSections(): HasMany { return $this->hasMany(\App\Models\ProjectMapSection::class); }

    public function getTotalPlotsAttribute(): int { return $this->properties()->count(); }
    public function getSoldPlotsAttribute(): int { return $this->properties()->where('status', 'sold')->count(); }
    public function getAvailablePlotsAttribute(): int { return $this->properties()->where('status', 'available')->count(); }
    public function getRevenueAttribute(): float { return (float) $this->properties()->where('status', 'sold')->sum('price'); }
}
