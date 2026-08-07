<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\ChartOfAccount;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    public function run(): void
    {
        $bankAccount = ChartOfAccount::where('code', '1010')->first();

        $accounts = [
            [
                'bank_name' => 'CRDB Bank Plc',
                'account_name' => 'GGS Operating Account',
                'account_number' => '0151012345600',
                'account_type' => 'current',
                'branch_name' => 'Kijitonyama',
                'chart_account_id' => $bankAccount?->id,
            ],
            [
                'bank_name' => 'NMB Bank Plc',
                'account_name' => 'GGS Collections Account',
                'account_number' => '23412300000001',
                'account_type' => 'current',
                'branch_name' => 'Mikocheni',
                'chart_account_id' => $bankAccount?->id,
            ],
        ];

        foreach ($accounts as $account) {
            BankAccount::firstOrCreate(
                ['account_number' => $account['account_number']],
                array_merge($account, ['created_by' => auth()->id() ?? 1])
            );
        }
    }
}
