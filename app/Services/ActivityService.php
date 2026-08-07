<?php

namespace App\Services;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Model;

class ActivityService
{
    public function log(string $description, ?Model $logable = null, string $type = 'info'): Activity
    {
        $user = auth()->user();

        return Activity::create([
            'user_id' => $user?->id,
            'branch_id' => $user?->branch_id,
            'description' => $description,
            'logable_type' => $logable ? get_class($logable) : null,
            'logable_id' => $logable?->getKey(),
            'type' => $type,
        ]);
    }
}
