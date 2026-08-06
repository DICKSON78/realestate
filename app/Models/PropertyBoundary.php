<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyBoundary extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'property.project';

    protected $fillable = ['property_id', 'coordinates', 'color', 'notes'];
    protected function casts(): array { return ['coordinates' => 'json']; }
    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
}
