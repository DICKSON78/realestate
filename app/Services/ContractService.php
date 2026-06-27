<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Installment;
use App\Models\InstallmentPlan;
use Carbon\Carbon;

class ContractService
{
    public function __construct(
        private NumberGeneratorService $numbers,
        private AuditService $audit,
        private ActivityService $activity
    ) {}

    public function create(array $data): Contract
    {
        $data['contract_number'] = $this->numbers->contractNumber();
        $data['created_by'] = auth()->id();
        $contract = Contract::create($data);

        if (isset($data['status']) && $data['status'] === 'active') {
            $contract->property()->update(['status' => 'reserved']);
        }

        $this->audit->log('contract_created', $contract);
        $this->activity->log("Contract {$contract->contract_number} created for {$contract->client->full_name}", $contract);

        return $contract;
    }

    public function approve(Contract $contract): Contract
    {
        $contract->update([
            'status' => 'active',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        $contract->property()->update(['status' => 'reserved']);
        $this->activity->log("Contract {$contract->contract_number} approved", $contract);
        return $contract;
    }

    public function createInstallmentPlan(Contract $contract, array $data): InstallmentPlan
    {
        $plan = InstallmentPlan::create([
            'contract_id' => $contract->id,
            'down_payment' => $data['down_payment'] ?? 0,
            'number_of_installments' => $data['number_of_installments'],
            'installment_amount' => $data['installment_amount'],
            'frequency' => $data['frequency'] ?? 'monthly',
            'start_date' => $data['start_date'],
            'notes' => $data['notes'] ?? null,
        ]);

        $installments = [];
        $dueDate = Carbon::parse($data['start_date']);
        $freqMap = ['monthly' => 'addMonth', 'quarterly' => 'addMonths', 'semi_annually' => 'addMonths', 'annually' => 'addYear'];
        $freqMethod = $freqMap[$data['frequency'] ?? 'monthly'];
        $freqAmount = $data['frequency'] === 'semi_annually' ? 6 : ($data['frequency'] === 'quarterly' ? 3 : 1);

        for ($i = 1; $i <= $data['number_of_installments']; $i++) {
            $installments[] = [
                'installment_plan_id' => $plan->id,
                'installment_number' => $i,
                'amount' => $data['installment_amount'],
                'due_date' => $dueDate->copy(),
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $dueDate = $freqAmount === 1 ? $dueDate->{$freqMethod}() : $dueDate->addMonths($freqAmount);
        }

        Installment::insert($installments);
        $this->activity->log("Installment plan created for contract {$contract->contract_number}", $contract);
        return $plan;
    }

    public function sign(Contract $contract, string $party, string $signaturePath): Contract
    {
        $data = $party === 'owner'
            ? ['signed_by_owner' => true, 'owner_signature_path' => $signaturePath]
            : ['signed_by_client' => true, 'client_signature_path' => $signaturePath];

        if ($contract->signed_by_owner && $contract->signed_by_client) {
            $data['signed_date'] = now();
        }

        $contract->update($data);
        $this->activity->log("Contract {$contract->contract_number} signed by {$party}", $contract);
        return $contract;
    }

    public function cancel(Contract $contract): Contract
    {
        $contract->update(['status' => 'cancelled']);
        $contract->property()->update(['status' => 'available']);
        $this->activity->log("Contract {$contract->contract_number} cancelled", $contract);
        return $contract;
    }

    public function markCompleted(Contract $contract): Contract
    {
        $contract->update(['status' => 'completed', 'signed_date' => now()]);
        if ($contract->type === 'sale') {
            $contract->property()->update(['status' => 'sold']);
        }
        $this->activity->log("Contract {$contract->contract_number} completed", $contract);
        return $contract;
    }
}
