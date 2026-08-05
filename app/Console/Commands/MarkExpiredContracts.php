<?php

namespace App\Console\Commands;

use App\Models\Contract;
use Illuminate\Console\Command;

class MarkExpiredContracts extends Command
{
    protected $signature = 'rems:mark-expired-contracts';

    protected $description = 'Mark active/pending contracts past their end date as expired';

    public function handle(): int
    {
        $count = Contract::whereIn('status', ['pending_approval', 'active'])
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', now()->toDateString())
            ->update(['status' => 'expired']);

        $this->info("Expired {$count} contract(s) past their end date.");

        return self::SUCCESS;
    }
}
