<?php

namespace App\Services;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Model;

class ActivityService
{
    public function log(string $description, ?Model $logable = null, string $type = 'info'): Activity
    {
        return Activity::create([
            'user_id' => auth()->id(),
            'description' => $description,
            'logable_type' => $logable ? get_class($logable) : null,
            'logable_id' => $logable?->getKey(),
            'type' => $type,
        ]);
    }
}
