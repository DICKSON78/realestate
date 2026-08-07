<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Activity extends Model
{
    protected $fillable = ['user_id', 'branch_id', 'description', 'logable_type', 'logable_id', 'type'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function logable(): MorphTo { return $this->morphTo(); }
    public function scopeRecent($q) { return $q->orderBy('created_at', 'desc')->limit(20); }
}
