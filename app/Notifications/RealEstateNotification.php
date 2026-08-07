<?php

namespace App\Notifications;

use App\Channels\AfricasTalkingChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RealEstateNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $subject,
        public string $message,
        public string $type = 'info',
        public ?string $actionUrl = null,
        public ?string $actionText = null,
        public ?string $phone = null,
        public ?string $email = null,
    ) {}

    public function via(object $notifiable): array
    {
        $channels = [];
        $prefs = $notifiable->notificationPreference;

        $emailEnabled = $prefs ? (bool) $prefs->email_enabled : true;
        $smsEnabled = $prefs ? (bool) $prefs->sms_enabled : true;

        if ($emailEnabled && $this->email) {
            $channels[] = 'mail';
        }
        if ($smsEnabled && $this->phone) {
            $channels[] = AfricasTalkingChannel::class;
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->subject)
            ->greeting('Hello!')
            ->line($this->message);

        if ($this->actionUrl && $this->actionText) {
            $mail->action($this->actionText, $this->actionUrl);
        }

        return $mail->line('Thank you for using Global Grid Surveyor Limited (GGS).');
    }

    public function toSms(object $notifiable): ?array
    {
        return [
            'phone' => $this->phone,
            'content' => strip_tags($this->subject . ': ' . $this->message),
        ];
    }
}
