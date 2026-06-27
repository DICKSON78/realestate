<?php

namespace App\Http\Controllers;

use App\Models\NotificationPreference;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NotificationPreferenceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $prefs = $user->notificationPreference;

        if (!$prefs) {
            $prefs = NotificationPreference::create([
                'notifiable_type' => get_class($user),
                'notifiable_id' => $user->id,
                'sms_enabled' => true,
                'email_enabled' => true,
                'whatsapp_enabled' => false,
                'quotation_sent' => true,
                'reservation_confirmed' => true,
                'payment_received' => true,
                'payment_overdue' => true,
                'site_visit_scheduled' => true,
                'contract_signed' => true,
                'installment_reminder' => true,
            ]);
        }

        return Inertia::render('Settings/Notifications', [
            'preferences' => $prefs,
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $prefs = $user->notificationPreference;

        $data = $request->validate([
            'sms_enabled' => 'boolean',
            'email_enabled' => 'boolean',
            'whatsapp_enabled' => 'boolean',
            'quotation_sent' => 'boolean',
            'reservation_confirmed' => 'boolean',
            'payment_received' => 'boolean',
            'payment_overdue' => 'boolean',
            'site_visit_scheduled' => 'boolean',
            'contract_signed' => 'boolean',
            'installment_reminder' => 'boolean',
        ]);

        if ($prefs) {
            $prefs->update($data);
        }

        return redirect()->back()->with('flash.success', 'Notification preferences updated.');
    }
}
