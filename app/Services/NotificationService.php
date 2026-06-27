<?php

namespace App\Services;

use App\Models\Client;
use App\Models\NotificationLog;
use App\Models\User;

class NotificationService
{
    public function sendSMS(string $recipient, string $message, ?array $context = null): NotificationLog
    {
        // Integration with SMS provider (Africa's Talking, Twilio, etc.)
        return NotificationLog::create([
            'channel' => 'sms',
            'recipient' => $recipient,
            'message' => $message,
            'status' => 'pending',
            'client_id' => $context['client_id'] ?? null,
            'user_id' => $context['user_id'] ?? null,
            'subject' => $context['subject'] ?? null,
        ]);
    }

    public function sendEmail(string $recipient, string $subject, string $message, ?array $context = null): NotificationLog
    {
        // Integration with email provider
        return NotificationLog::create([
            'channel' => 'email',
            'recipient' => $recipient,
            'subject' => $subject,
            'message' => $message,
            'status' => 'pending',
            'client_id' => $context['client_id'] ?? null,
            'user_id' => $context['user_id'] ?? null,
        ]);
    }

    public function sendWhatsApp(string $recipient, string $message, ?array $context = null): NotificationLog
    {
        // Integration with WhatsApp Business API
        return NotificationLog::create([
            'channel' => 'whatsapp',
            'recipient' => $recipient,
            'message' => $message,
            'status' => 'pending',
            'client_id' => $context['client_id'] ?? null,
            'user_id' => $context['user_id'] ?? null,
        ]);
    }

    public function notifyClient(Client $client, string $subject, string $message): void
    {
        if ($client->phone) {
            $this->sendSMS($client->phone, $message, ['client_id' => $client->id, 'subject' => $subject]);
        }
        if ($client->email) {
            $this->sendEmail($client->email, $subject, $message, ['client_id' => $client->id]);
        }
    }

    public function notifyUser(User $user, string $subject, string $message): void
    {
        if ($user->phone) {
            $this->sendSMS($user->phone, $message, ['user_id' => $user->id, 'subject' => $subject]);
        }
        if ($user->email) {
            $this->sendEmail($user->email, $subject, $message, ['user_id' => $user->id]);
        }
    }
}
