<?php

namespace App\Services;

use App\Contracts\PaymentProvider;
use App\Models\MobileMoneyTransaction;
use Illuminate\Support\Facades\Log;

class MobileMoneyService
{
    protected PaymentProvider $provider;

    public function __construct(?PaymentProvider $provider = null)
    {
        $this->provider = $provider ?? app(MpesaProvider::class);
    }

    public function setProvider(PaymentProvider $provider): void
    {
        $this->provider = $provider;
    }

    public function initiatePayment(
        string $phone,
        float $amount,
        string $reference,
        string $description,
        $payable = null
    ): array {
        $result = $this->provider->initiate($phone, $amount, $reference, $description);

        $transaction = MobileMoneyTransaction::create([
            'payable_type' => $payable ? get_class($payable) : null,
            'payable_id' => $payable ? $payable->id : null,
            'provider' => $this->provider->name(),
            'phone' => $phone,
            'amount' => $amount,
            'reference' => $reference,
            'checkout_request_id' => $result['checkout_request_id'] ?? null,
            'description' => $description,
            'status' => $result['success'] ? 'pending' : 'failed',
            'response' => json_encode($result['data'] ?? []),
            'result_code' => $result['data']['ResponseCode'] ?? null,
            'result_description' => $result['message'] ?? null,
        ]);

        return [
            'success' => $result['success'],
            'message' => $result['message'],
            'transaction' => $transaction,
            'checkout_request_id' => $result['checkout_request_id'] ?? null,
        ];
    }

    public function handleCallback(array $data): array
    {
        $result = $this->provider->handleCallback($data);

        $transaction = $this->findPendingTransaction($result);

        if ($transaction) {
            $transactionId = $result['transaction_id'] ?? null;

            if ($transactionId && MobileMoneyTransaction::where('transaction_id', $transactionId)
                ->where('status', 'success')
                ->where('id', '!=', $transaction->id)
                ->exists()) {
                Log::warning('Duplicate M-Pesa callback rejected', [
                    'transaction_id' => $transactionId,
                    'transaction' => $transaction->id,
                ]);

                return $result;
            }

            $transaction->update([
                'status' => $result['success'] ? 'success' : 'failed',
                'transaction_id' => $transactionId ?? $transaction->transaction_id,
                'result_code' => $result['result_code'] ?? null,
                'result_description' => $result['result_description'] ?? null,
                'response' => json_encode($data),
                'completed_at' => now(),
            ]);

            if ($result['success'] && $transaction->payable) {
                $payable = $transaction->payable;
                if ($payable && in_array('App\Models\Concerns\HasPayments', class_uses_recursive($payable))) {
                    $payable->markPaymentReceived($transaction->amount);
                }
            }
        }

        return $result;
    }

    protected function findPendingTransaction(array $result): ?MobileMoneyTransaction
    {
        $checkoutRequestId = $result['checkout_request_id'] ?? null;

        if ($checkoutRequestId) {
            $transaction = MobileMoneyTransaction::where('status', 'pending')
                ->where('provider', $this->provider->name())
                ->where('checkout_request_id', $checkoutRequestId)
                ->latest()
                ->first();

            if ($transaction) {
                return $transaction;
            }
        }

        return MobileMoneyTransaction::where('status', 'pending')
            ->where('provider', $this->provider->name())
            ->where('phone', $result['phone'] ?? '')
            ->where('amount', $result['amount'] ?? '')
            ->where('created_at', '>=', now()->subHours(24))
            ->latest()
            ->first();
    }

    public function verifyCallbackSignature(string $rawBody, ?string $signature): bool
    {
        $publicKey = config('services.mpesa.public_key');

        if (!$publicKey || !is_file($publicKey)) {
            if ($publicKey) {
                Log::warning('M-Pesa callback signature verification skipped: public key file not found', ['path' => $publicKey]);
            }

            return true;
        }

        $key = openssl_pkey_get_public((string) file_get_contents($publicKey));

        if (!$key || !$signature) {
            Log::warning('M-Pesa callback signature verification failed: missing key or signature');

            return false;
        }

        return openssl_verify($rawBody, base64_decode($signature), $key, OPENSSL_ALGO_SHA256) === 1;
    }

    public function checkStatus($transactionOrCheckoutId): array
    {
        $checkoutId = $transactionOrCheckoutId instanceof MobileMoneyTransaction
            ? ($transactionOrCheckoutId->response ? json_decode($transactionOrCheckoutId->response, true)['CheckoutRequestID'] ?? '' : '')
            : $transactionOrCheckoutId;

        return $this->provider->checkStatus($checkoutId);
    }
}
