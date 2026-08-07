<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Installment;

class PaymentService
{
    public function __construct(
        private AuditService $audit,
        private ActivityService $activity,
        private JournalAutoPoster $poster
    ) {}

    public function record(array $data): ContractPayment
    {
        $data['received_by'] = auth()->id();
        $payment = ContractPayment::create($data);

        $this->audit->log('payment_recorded', $payment);
        $this->activity->log(
            "Payment of {$payment->amount} recorded for contract {$payment->contract->contract_number}",
            $payment
        );

        return $payment;
    }

    public function verify(ContractPayment $payment): ContractPayment
    {
        $payment->update([
            'status' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        // Auto-assign to installment if plan exists
        $plan = $payment->contract->installmentPlan;
        if ($plan) {
            $pending = $plan->installments()->where('status', 'pending')->orderBy('due_date')->first();
            if ($pending) {
                $paidAmount = min($payment->amount, $pending->amount);
                $pending->update([
                    'paid_amount' => $paidAmount,
                    'paid_date' => now(),
                    'status' => $paidAmount >= $pending->amount ? 'paid' : 'partial',
                    'payment_id' => $payment->id,
                ]);
            }
        }

        $this->activity->log("Payment {$payment->id} verified", $payment);
        $this->poster->postPayment($payment);
        return $payment;
    }

    public function getContractBalance(Contract $contract): array
    {
        $totalPaid = (float) $contract->payments()->where('status', 'verified')->sum('amount');
        return [
            'total_amount' => (float) $contract->total_amount,
            'total_paid' => $totalPaid,
            'balance' => max(0, (float) $contract->total_amount - $totalPaid),
            'payment_percentage' => $contract->total_amount > 0
                ? round(($totalPaid / $contract->total_amount) * 100, 2) : 0,
        ];
    }
}
