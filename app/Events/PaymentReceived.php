<?php

namespace App\Events;

use App\Models\ContractPayment;
use App\Models\Reservation;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentReceived
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public ContractPayment $payment,
        public string $method = 'mobile_money',
    ) {}
}
