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
            'branch_id' => $this->resolveBranchId($logable, $user),
            'description' => $description,
            'logable_type' => $logable ? get_class($logable) : null,
            'logable_id' => $logable?->getKey(),
            'type' => $type,
        ]);
    }

    public function resolveBranchId(?Model $logable, $fallbackUser = null): ?int
    {
        if ($logable) {
            $resolved = $this->resolveFromModel($logable);
            if ($resolved) {
                return $resolved;
            }
        }

        return $fallbackUser?->branch_id ?? auth()->user()?->branch_id;
    }

    private function resolveFromModel(Model $model): ?int
    {
        $attributes = $model->getAttributes();
        if (array_key_exists('branch_id', $attributes) && $attributes['branch_id']) {
            return $attributes['branch_id'];
        }

        foreach (['branch', 'project', 'property', 'contract', 'client'] as $relation) {
            if (method_exists($model, $relation)) {
                $related = $model->{$relation};
                if ($related instanceof Model) {
                    $nested = $this->resolveFromModel($related);
                    if ($nested) {
                        return $nested;
                    }
                }
            }
        }

        return null;
    }
}
