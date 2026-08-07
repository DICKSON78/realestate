<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use Illuminate\Database\Seeder;

class ChartOfAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // Assets
            ['code' => '1000', 'name' => 'Cash on Hand', 'type' => 'asset', 'category' => 'Current Assets'],
            ['code' => '1010', 'name' => 'Cash at Bank', 'type' => 'asset', 'category' => 'Current Assets'],
            ['code' => '1100', 'name' => 'Accounts Receivable', 'type' => 'asset', 'category' => 'Current Assets'],
            ['code' => '1200', 'name' => 'Mobile Money Accounts', 'type' => 'asset', 'category' => 'Current Assets'],
            ['code' => '1300', 'name' => 'Property Holdings', 'type' => 'asset', 'category' => 'Fixed Assets'],
            ['code' => '1400', 'name' => 'Other Assets', 'type' => 'asset', 'category' => 'Fixed Assets'],

            // Liabilities
            ['code' => '2000', 'name' => 'Accounts Payable', 'type' => 'liability', 'category' => 'Current Liabilities'],
            ['code' => '2100', 'name' => 'Unearned Revenue', 'type' => 'liability', 'category' => 'Current Liabilities'],
            ['code' => '2200', 'name' => 'Statutory Deductions Payable', 'type' => 'liability', 'category' => 'Current Liabilities'],
            ['code' => '2210', 'name' => 'NSSF Payable', 'type' => 'liability', 'category' => 'Current Liabilities'],
            ['code' => '2220', 'name' => 'NHIF Payable', 'type' => 'liability', 'category' => 'Current Liabilities'],
            ['code' => '2230', 'name' => 'PAYE Payable', 'type' => 'liability', 'category' => 'Current Liabilities'],
            ['code' => '2300', 'name' => 'Loans Payable', 'type' => 'liability', 'category' => 'Long Term Liabilities'],

            // Equity
            ['code' => '3000', 'name' => 'Owner\'s Equity', 'type' => 'equity', 'category' => 'Equity'],
            ['code' => '3100', 'name' => 'Retained Earnings', 'type' => 'equity', 'category' => 'Equity'],

            // Revenue
            ['code' => '4000', 'name' => 'Property Sales Revenue', 'type' => 'revenue', 'category' => 'Revenue'],
            ['code' => '4100', 'name' => 'Other Income', 'type' => 'revenue', 'category' => 'Revenue'],

            // Expenses
            ['code' => '5000', 'name' => 'Cost of Goods Sold', 'type' => 'expense', 'category' => 'Cost of Sales'],
            ['code' => '5100', 'name' => 'Salaries & Wages', 'type' => 'expense', 'category' => 'Operating Expenses'],
            ['code' => '5110', 'name' => 'Staff Allowances (Posho)', 'type' => 'expense', 'category' => 'Operating Expenses'],
            ['code' => '5200', 'name' => 'Commissions Paid', 'type' => 'expense', 'category' => 'Operating Expenses'],
            ['code' => '5300', 'name' => 'Marketing & Advertising', 'type' => 'expense', 'category' => 'Operating Expenses'],
            ['code' => '5400', 'name' => 'Utilities', 'type' => 'expense', 'category' => 'Operating Expenses'],
            ['code' => '5500', 'name' => 'Transport & Travel', 'type' => 'expense', 'category' => 'Operating Expenses'],
            ['code' => '5600', 'name' => 'Office Supplies', 'type' => 'expense', 'category' => 'Operating Expenses'],
            ['code' => '5700', 'name' => 'Maintenance', 'type' => 'expense', 'category' => 'Operating Expenses'],
            ['code' => '5800', 'name' => 'Food & Entertainment', 'type' => 'expense', 'category' => 'Operating Expenses'],
            ['code' => '5900', 'name' => 'Other Operating Expenses', 'type' => 'expense', 'category' => 'Operating Expenses'],
        ];

        foreach ($accounts as $account) {
            ChartOfAccount::firstOrCreate(['code' => $account['code']], $account);
        }
    }
}
