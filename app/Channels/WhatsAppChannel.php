<?php

namespace App\Channels;

use App\Services\WhatsAppService;
use Illuminate\Notifications\Notification;

class WhatsAppChannel
{
    public function __construct(protected WhatsAppService $whatsapp) {}

    public function send(object $notifiable, Notification $notification): void
    {
        $message = $notification->toWhatsApp($notifiable);
        $phone = $notifiable->phone;

        if (!$phone) return;

        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (substr($phone, 0, 1) === '0') {
            $phone = '255' . substr($phone, 1);
        }
        if (substr($phone, 0, 3) !== '255') {
            $phone = '255' . $phone;
        }

        $this->whatsapp->sendMessage($phone, $message);
    }
}
