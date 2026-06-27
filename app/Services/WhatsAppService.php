<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $token;
    protected string $phoneNumberId;
    protected string $apiVersion;

    public function __construct()
    {
        $this->token = config('services.whatsapp.token');
        $this->phoneNumberId = config('services.whatsapp.phone_number_id');
        $this->apiVersion = config('services.whatsapp.api_version', 'v22.0');
    }

    public function sendMessage(string $to, string $message): array
    {
        if (!$this->token || !$this->phoneNumberId) {
            Log::warning('WhatsApp not configured. Skipping message.', ['to' => $to]);
            return ['status' => 'skipped', 'message' => 'WhatsApp not configured'];
        }

        $response = Http::withToken($this->token)
            ->post("https://graph.facebook.com/{$this->apiVersion}/{$this->phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'text',
                'text' => ['body' => $message],
            ]);

        if ($response->failed()) {
            Log::error('WhatsApp send failed', ['response' => $response->body()]);
            return ['status' => 'failed', 'error' => $response->json()];
        }

        return ['status' => 'sent', 'response' => $response->json()];
    }

    public function sendTemplate(string $to, string $templateName, array $parameters = []): array
    {
        if (!$this->token || !$this->phoneNumberId) {
            return ['status' => 'skipped', 'message' => 'WhatsApp not configured'];
        }

        $components = [
            'type' => 'body',
            'parameters' => array_map(fn($p) => ['type' => 'text', 'text' => $p], $parameters),
        ];

        $response = Http::withToken($this->token)
            ->post("https://graph.facebook.com/{$this->apiVersion}/{$this->phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => ['code' => 'en'],
                    'components' => [$components],
                ],
            ]);

        if ($response->failed()) {
            Log::error('WhatsApp template send failed', ['response' => $response->body()]);
            return ['status' => 'failed', 'error' => $response->json()];
        }

        return ['status' => 'sent', 'response' => $response->json()];
    }
}
