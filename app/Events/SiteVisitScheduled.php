<?php

namespace App\Events;

use App\Models\SiteVisit;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SiteVisitScheduled
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public SiteVisit $visit) {}
}
