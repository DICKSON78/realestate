<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectMapSection extends Model
{
    protected $fillable = ['project_id', 'image_path', 'label', 'corners'];

    protected function casts(): array
    {
        return [
            'corners' => 'array',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
