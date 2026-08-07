<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Services\ActivityService;
use Illuminate\Console\Command;

class ReindexActivityBranches extends Command
{
    protected $signature = 'rems:reindex-activity-branches';

    protected $description = 'Recompute the branch_id of existing activity records from their logable entity.';

    public function handle(ActivityService $service): int
    {
        $count = 0;
        Activity::with('logable')->orderBy('id')->chunkById(500, function ($activities) use ($service, &$count) {
            foreach ($activities as $activity) {
                if (! $activity->logable) {
                    continue;
                }
                $branchId = $service->resolveBranchId($activity->logable);
                if ($branchId && $branchId !== $activity->branch_id) {
                    $activity->branch_id = $branchId;
                    $activity->save();
                    $count++;
                }
            }
        });

        $this->info("Reindexed {$count} activity record(s).");
        return 0;
    }
}
