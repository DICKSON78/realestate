<?php

namespace App\Listeners;

use App\Events\PaymentReceived;
use App\Notifications\RealEstateNotification;

class NotifyPaymentReceived
{
    public function handle(PaymentReceived $event): void
    {
        $payment = $event->payment;
        $contract = $payment->contract;
        $client = $contract->client;
        $user = $contract->createdBy;

        if ($client) {
            $client->notify(new RealEstateNotification(
                subject: 'Payment Received',
                message: "Your payment of TZS " . number_format($payment->amount) . " for {$contract->contract_number} has been received.",
                type: 'payment',
                phone: $client->phone,
                email: $client->email,
            ));
        }

        if ($user) {
            $user->notify(new RealEstateNotification(
                subject: 'Payment Received',
                message: "Payment of TZS " . number_format($payment->amount) . " received for {$contract->contract_number}.",
                type: 'payment',
            ));
        }
    }
}
