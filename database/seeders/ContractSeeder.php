<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Installment;
use App\Models\InstallmentPlan;
use App\Services\NumberGeneratorService;
use Illuminate\Database\Seeder;

class ContractSeeder extends Seeder
{
    public function run(NumberGeneratorService $numbers): void
    {
        // Contract 1 - Active
        $contract = Contract::create([
            'contract_number' => $numbers->contractNumber(),
            'property_id' => 5, 'client_id' => 1, 'type' => 'sale',
            'status' => 'active', 'start_date' => now()->subMonths(3),
            'total_amount' => 85000000, 'deposit_amount' => 17000000,
            'created_by' => 4,
        ]);

        ContractPayment::create([
            'contract_id' => $contract->id, 'amount' => 17000000,
            'payment_date' => now()->subMonths(3), 'payment_method' => 'bank_transfer',
            'status' => 'verified', 'verified_at' => now(), 'received_by' => 4,
        ]);

        ContractPayment::create([
            'contract_id' => $contract->id, 'amount' => 10000000,
            'payment_date' => now()->subMonth(), 'payment_method' => 'mobile_money',
            'status' => 'verified', 'verified_at' => now(), 'received_by' => 7,
        ]);

        $plan = InstallmentPlan::create([
            'contract_id' => $contract->id, 'down_payment' => 17000000,
            'number_of_installments' => 12, 'installment_amount' => 5666667,
            'frequency' => 'monthly', 'start_date' => now()->addMonth(),
        ]);

        for ($i = 1; $i <= 12; $i++) {
            Installment::create([
                'installment_plan_id' => $plan->id, 'installment_number' => $i,
                'amount' => 5666667, 'due_date' => now()->addMonths($i),
                'status' => $i <= 2 ? 'paid' : 'pending',
                'paid_date' => $i <= 2 ? now()->subMonths(3 - $i) : null,
                'paid_amount' => $i <= 2 ? 5666667 : 0,
            ]);
        }

        // Contract 2 - Draft
        Contract::create([
            'contract_number' => $numbers->contractNumber(),
            'property_id' => 7, 'client_id' => 3, 'type' => 'sale',
            'status' => 'draft', 'start_date' => now(),
            'total_amount' => 45000000, 'deposit_amount' => 9000000,
            'created_by' => 4,
        ]);

        // Contract 3 - Completed
        $contract3 = Contract::create([
            'contract_number' => $numbers->contractNumber(),
            'property_id' => 2, 'client_id' => 4, 'type' => 'sale',
            'status' => 'completed', 'start_date' => now()->subMonths(8),
            'end_date' => now()->subMonth(),
            'total_amount' => 45000000, 'deposit_amount' => 45000000,
            'signed_by_owner' => true, 'signed_by_client' => true,
            'signed_date' => now()->subMonths(7), 'created_by' => 3,
        ]);

        ContractPayment::create([
            'contract_id' => $contract3->id, 'amount' => 45000000,
            'payment_date' => now()->subMonths(7), 'payment_method' => 'bank_transfer',
            'status' => 'verified', 'verified_at' => now()->subMonths(7), 'received_by' => 3,
        ]);
    }
}
