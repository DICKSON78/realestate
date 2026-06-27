<?php

namespace App\Listeners;

use App\Events\SiteVisitScheduled;
use App\Notifications\RealEstateNotification;

class NotifySiteVisitScheduled
{
    public function handle(SiteVisitScheduled $event): void
    {
        $visit = $event->visit;
        $client = $visit->client;

        if ($client) {
            $client->notify(new RealEstateNotification(
                subject: 'Site Visit Scheduled',
                message: "Your site visit to {$visit->property->name} is scheduled for {$visit->scheduled_date} at {$visit->scheduled_time}.",
                type: 'site_visit',
                phone: $client->phone,
                email: $client->email,
            ));
        }
    }
}
