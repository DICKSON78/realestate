<?php

namespace App\Listeners;

use App\Events\QuotationSent;
use App\Notifications\RealEstateNotification;

class NotifyQuotationSent
{
    public function handle(QuotationSent $event): void
    {
        $quotation = $event->quotation;
        $client = $quotation->client;

        if ($client) {
            $client->notify(new RealEstateNotification(
                subject: 'Quotation Received',
                message: "Your quotation {$quotation->quotation_number} for TZS " . number_format($quotation->grand_total) . " is ready. Valid until {$quotation->valid_until->format('d M Y')}.",
                type: 'quotation',
                phone: $client->phone,
                email: $client->email,
            ));
        }
    }
}
