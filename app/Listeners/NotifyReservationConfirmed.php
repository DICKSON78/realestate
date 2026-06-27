<?php

namespace App\Listeners;

use App\Events\ReservationConfirmed;
use App\Notifications\RealEstateNotification;

class NotifyReservationConfirmed
{
    public function handle(ReservationConfirmed $event): void
    {
        $reservation = $event->reservation;
        $client = $reservation->client;
        $user = $reservation->processedBy;

        if ($client) {
            $client->notify(new RealEstateNotification(
                subject: 'Reservation Confirmed',
                message: "Your reservation {$reservation->reservation_number} for {$reservation->property->name} has been confirmed.",
                type: 'reservation',
                phone: $client->phone,
                email: $client->email,
            ));
        }

        if ($user) {
            $user->notify(new RealEstateNotification(
                subject: 'Reservation Confirmed',
                message: "Reservation {$reservation->reservation_number} for {$reservation->property->name} confirmed.",
                type: 'reservation',
            ));
        }
    }
}
