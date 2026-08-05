<?php

use App\Console\Commands\MarkExpiredContracts;
use App\Console\Commands\MarkOverdueInstallments;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily housekeeping for contract payment schedules
Schedule::command(MarkOverdueInstallments::class)->dailyAt('00:05');
Schedule::command(MarkExpiredContracts::class)->dailyAt('00:10');
