<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    public function verify(Request $request)
    {
        $verifyToken = config('services.whatsapp.verify_token', 'rems_verify_token_2026');

        if ($request->hub_verify_token === $verifyToken) {
            return response($request->hub_challenge, 200);
        }
        return response('Forbidden', 403);
    }

    public function handle(Request $request): JsonResponse
    {
        Log::info('WhatsApp webhook received', $request->all());

        $entry = $request->input('entry.0');
        $change = $entry['changes'][0] ?? null;
        $messages = $change['value']['messages'] ?? [];

        foreach ($messages as $msg) {
            if ($msg['type'] === 'text') {
                $from = $msg['from'];
                $text = $msg['text']['body'];

                $lead = Lead::firstOrCreate(
                    ['phone' => $from],
                    [
                        'first_name' => 'WhatsApp',
                        'last_name' => 'Lead',
                        'source' => 'whatsapp',
                        'stage' => 'new',
                        'notes' => "Auto-created from WhatsApp: {$text}",
                    ]
                );

                if (!$lead->wasRecentlyCreated) {
                    $lead->notes = ($lead->notes ? $lead->notes . "\n" : '') . "[{$msg['timestamp']}] {$text}";
                    $lead->save();
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
