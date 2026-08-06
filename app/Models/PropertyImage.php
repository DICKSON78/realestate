<?php

namespace App\Models;

use App\Models\Traits\HasBranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyImage extends Model
{
    use HasBranchScope;

    protected $branchScopeStrategy = 'property.project';

    protected $fillable = ['property_id', 'path', 'is_primary', 'caption', 'sort_order'];
    protected function casts(): array { return ['is_primary' => 'boolean', 'sort_order' => 'integer']; }
    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
}
