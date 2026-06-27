<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AfricasTalkingChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        $message = $notification->toSms($notifiable);
        if (!$message || !$message['phone']) return;

        $username = config('services.africastalking.username');
        $apiKey = config('services.africastalking.api_key');
        $from = config('services.africastalking.from');

        if (!$apiKey) {
            Log::warning('Africa\'s Talking API key not configured. SMS not sent.', ['phone' => $message['phone']]);
            return;
        }

        $response = Http::withHeaders(['apiKey' => $apiKey])
            ->post('https://api.africastalking.com/version1/messaging', [
                'username' => $username,
                'to' => $message['phone'],
                'message' => $message['content'],
                'from' => $from,
            ]);

        if (!$response->successful()) {
            Log::error('Africa\'s Talking SMS failed', ['response' => $response->body()]);
        }
    }
}
