<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class NotificationPreference extends Model
{
    protected $fillable = [
        'notifiable_type', 'notifiable_id', 'email_enabled',
        'sms_enabled', 'whatsapp_enabled',
        'email_address', 'phone_number',
        'quotation_sent', 'reservation_confirmed', 'payment_received',
        'payment_overdue', 'site_visit_scheduled', 'contract_signed',
        'installment_reminder',
    ];

    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }
}
