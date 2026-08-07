<?php

namespace App\Services;

use App\Contracts\PaymentProvider;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MpesaProvider implements PaymentProvider
{
    protected string $consumerKey;
    protected string $consumerSecret;
    protected string $passkey;
    protected string $shortcode;
    protected string $environment;
    protected string $callbackUrl;

    public function __construct()
    {
        $this->consumerKey = config('services.mpesa.consumer_key');
        $this->consumerSecret = config('services.mpesa.consumer_secret');
        $this->passkey = config('services.mpesa.passkey');
        $this->shortcode = config('services.mpesa.shortcode');
        $this->environment = config('services.mpesa.environment', 'sandbox');
        $this->callbackUrl = config('services.mpesa.callback_url');
    }

    public function name(): string
    {
        return 'M-Pesa';
    }

    protected function baseUrl(): string
    {
        return $this->environment === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    protected function getToken(): string
    {
        $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
            ->get($this->baseUrl() . '/oauth/v1/generate?grant_type=client_credentials');

        if (!$response->successful()) {
            Log::error('M-Pesa token generation failed', ['response' => $response->body()]);
            throw new \RuntimeException('Failed to generate M-Pesa access token');
        }

        return $response->json('access_token');
    }

    public function initiate(string $phone, float $amount, string $reference, string $description): array
    {
        $phone = $this->formatPhone($phone);
        $token = $this->getToken();
        $timestamp = date('YmdHis');
        $password = base64_encode($this->shortcode . $this->passkey . $timestamp);

        $payload = [
            'BusinessShortCode' => $this->shortcode,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'TransactionType' => 'CustomerPayBillOnline',
            'Amount' => (int) round($amount),
            'PartyA' => $phone,
            'PartyB' => $this->shortcode,
            'PhoneNumber' => $phone,
            'CallBackURL' => $this->callbackUrl,
            'AccountReference' => $reference,
            'TransactionDesc' => $description,
        ];

        $response = Http::withToken($token)
            ->post($this->baseUrl() . '/mpesa/stkpush/v1/processrequest', $payload);

        $body = $response->json();

        if (!$response->successful()) {
            Log::error('M-Pesa STK push failed', ['payload' => $payload, 'response' => $body]);
            return ['success' => false, 'message' => $body['errorMessage'] ?? 'Payment initiation failed', 'data' => $body];
        }

        return [
            'success' => true,
            'message' => 'Payment prompt sent to phone',
            'data' => $body,
            'merchant_request_id' => $body['MerchantRequestID'] ?? null,
            'checkout_request_id' => $body['CheckoutRequestID'] ?? null,
        ];
    }

    public function checkStatus(string $checkoutRequestId): array
    {
        $token = $this->getToken();
        $timestamp = date('YmdHis');
        $password = base64_encode($this->shortcode . $this->passkey . $timestamp);

        $payload = [
            'BusinessShortCode' => $this->shortcode,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'CheckoutRequestID' => $checkoutRequestId,
        ];

        $response = Http::withToken($token)
            ->post($this->baseUrl() . '/mpesa/stkpushquery/v1/query', $payload);

        $body = $response->json();
        $resultCode = $body['ResultCode'] ?? 1;

        return [
            'success' => $resultCode === 0,
            'result_code' => $resultCode,
            'result_description' => $body['ResultDesc'] ?? 'Unknown',
            'data' => $body,
        ];
    }

    public function handleCallback(array $data): array
    {
        $body = $data['Body'] ?? [];
        $stkCallback = $body['stkCallback'] ?? [];
        $resultCode = $stkCallback['ResultCode'] ?? 1;
        $metadata = $stkCallback['CallbackMetadata']['Item'] ?? [];

        $transactionId = '';
        $phone = '';
        $amount = null;
        foreach ($metadata as $item) {
            if ($item['Name'] === 'MpesaReceiptNumber') $transactionId = $item['Value'] ?? '';
            if ($item['Name'] === 'PhoneNumber') $phone = $item['Value'] ?? '';
            if ($item['Name'] === 'Amount') $amount = $item['Value'] ?? null;
        }

        return [
            'success' => $resultCode === 0,
            'transaction_id' => $transactionId,
            'phone' => $phone,
            'amount' => $amount !== null ? (float) $amount : null,
            'result_code' => $resultCode,
            'result_description' => $stkCallback['ResultDesc'] ?? '',
            'checkout_request_id' => $stkCallback['CheckoutRequestID'] ?? '',
            'raw' => $data,
        ];
    }

    protected function formatPhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($phone) === 9) $phone = '255' . $phone;
        if (strlen($phone) === 10 && $phone[0] === '0') $phone = '255' . substr($phone, 1);
        return $phone;
    }
}
