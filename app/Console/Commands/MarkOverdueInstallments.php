<?php

namespace App\Console\Commands;

use App\Models\Installment;
use Illuminate\Console\Command;

class MarkOverdueInstallments extends Command
{
    protected $signature = 'rems:mark-overdue-installments';

    protected $description = 'Mark unpaid installments past their due date as overdue';

    public function handle(): int
    {
        $count = Installment::whereIn('status', ['pending', 'partial'])
            ->whereDate('due_date', '<', now()->toDateString())
            ->whereNull('paid_date')
            ->update(['status' => 'overdue']);

        $this->info("Marked {$count} installment(s) as overdue.");

        return self::SUCCESS;
    }
}
