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

        $transaction = MobileMoneyTransaction::where('status', 'pending')
            ->where('provider', $this->provider->name())
            ->latest()
            ->first();

        if ($transaction) {
            $transaction->update([
                'status' => $result['success'] ? 'success' : 'failed',
                'transaction_id' => $result['transaction_id'] ?? $transaction->transaction_id,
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

    public function checkStatus($transactionOrCheckoutId): array
    {
        $checkoutId = $transactionOrCheckoutId instanceof MobileMoneyTransaction
            ? ($transactionOrCheckoutId->response ? json_decode($transactionOrCheckoutId->response, true)['CheckoutRequestID'] ?? '' : '')
            : $transactionOrCheckoutId;

        return $this->provider->checkStatus($checkoutId);
    }
}
