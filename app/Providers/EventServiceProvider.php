<?php

namespace App\Providers;

use App\Events\PaymentReceived;
use App\Events\QuotationSent;
use App\Events\ReservationConfirmed;
use App\Events\SiteVisitScheduled;
use App\Listeners\NotifyPaymentReceived;
use App\Listeners\NotifyQuotationSent;
use App\Listeners\NotifyReservationConfirmed;
use App\Listeners\NotifySiteVisitScheduled;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        PaymentReceived::class => [NotifyPaymentReceived::class],
        QuotationSent::class => [NotifyQuotationSent::class],
        ReservationConfirmed::class => [NotifyReservationConfirmed::class],
        SiteVisitScheduled::class => [NotifySiteVisitScheduled::class],
    ];

    public function boot(): void
    {
        //
    }
}
