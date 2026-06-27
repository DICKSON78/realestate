<?php

namespace Database\Seeders;

use App\Models\Commission;
use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Expense;
use App\Models\Lead;
use App\Models\Property;
use App\Services\NumberGeneratorService;
use Illuminate\Database\Seeder;

class ReportDataSeeder extends Seeder
{
    public function run(NumberGeneratorService $numbers): void
    {
        $categories = ['Marketing', 'Utilities', 'Transport', 'Office Supplies', 'Maintenance', 'Food & Entertainment'];
        $descriptions = [
            'Marketing' => ['Facebook Ads Campaign', 'Google Ads', 'Billboard Rental', 'Brochure Printing', 'TV Commercial'],
            'Utilities' => ['Electricity Bill', 'Water Bill', 'Internet Service', 'Phone Airtime'],
            'Transport' => ['Fuel Reimbursement', 'Client Site Visit Transport', 'Staff Bus Fare', 'Vehicle Maintenance'],
            'Office Supplies' => ['Printer Toner', 'Stationery', 'Office Furniture', 'Cleaning Supplies'],
            'Maintenance' => ['AC Repair', 'Plumbing Fix', 'Painting', 'Electrical Repairs'],
            'Food & Entertainment' => ['Client Lunch Meeting', 'Staff Team Lunch', 'Office Snacks', 'Refreshments'],
        ];

        // Expenses across branches for current year
        $branchIds = [1, 2, 3, 4, 5];
        $now = now();
        for ($m = 1; $m <= (int) $now->month; $m++) {
            foreach ($branchIds as $bi) {
                $cat = $categories[array_rand($categories)];
                $desc = $descriptions[$cat][array_rand($descriptions[$cat])];
                Expense::create([
                    'branch_id' => $bi,
                    'category' => $cat,
                    'description' => $desc . ' - ' . str_pad((string) $m, 2, '0', STR_PAD_LEFT),
                    'amount' => rand(200000, 3000000),
                    'incurred_date' => now()->month($m)->startOfMonth()->addDays(rand(1, 25)),
                    'created_by' => rand(1, 5),
                ]);
            }
        }

        // Additional leads for sales forecast
        $stages = ['new', 'contacted', 'interested', 'negotiating', 'reserved'];
        $leadData = [
            ['Sarah', 'Mushi', '+255713300010', 'website', 'negotiating', 4, 'Looking for luxury villa in Zanzibar', 150000000, 250000000, 'Zanzibar'],
            ['Peter', 'Msola', '+255713300011', 'referral', 'interested', 4, 'Referred by James. Needs 3-bed house in Mwanza.', 40000000, 60000000, 'Mwanza'],
            ['Grace', 'Kato', '+255713300012', 'social_media', 'new', 4, 'Young professional looking for 1-bed apartment', 25000000, 40000000, 'Dar es Salaam'],
            ['Daniel', 'Magesa', '+255713300013', 'walk_in', 'reserved', 4, 'Reserved plot at Kigamboni. Processing reservation.', 30000000, 35000000, 'Dar es Salaam'],
            ['Fatuma', 'Salum', '+255713300014', 'website', 'interested', 4, 'Looking for commercial space in Arusha', 80000000, 120000000, 'Arusha'],
            ['Kelvin', 'Mushi', '+255713300015', 'call', 'new', 4, 'Called office. Interested in investment properties.', 50000000, 100000000, 'Dar es Salaam'],
            ['Amina', 'Hassan', '+255713300016', 'referral', 'contacted', 4, 'Referred by Angel. Looking for plot.', 20000000, 35000000, 'Dar es Salaam'],
            ['George', 'Mrema', '+255713300017', 'social_media', 'negotiating', 4, 'Negotiating price for Mivumoni Estate plot.', 45000000, 55000000, 'Dar es Salaam'],
        ];

        foreach ($leadData as $ld) {
            Lead::create([
                'first_name' => $ld[0], 'last_name' => $ld[1], 'phone' => $ld[2],
                'source' => $ld[3], 'stage' => $ld[4], 'assigned_to' => $ld[5],
                'notes' => $ld[6], 'budget_min' => $ld[7], 'budget_max' => $ld[8],
                'preferred_region' => $ld[9],
            ]);
        }

        // More contracts with payments
        $contracts = [
            ['property_id' => 8, 'client_id' => 5, 'total_amount' => 65000000, 'deposit' => 13000000, 'status' => 'active', 'created_by' => 4, 'start' => 4],
            ['property_id' => 10, 'client_id' => 6, 'total_amount' => 95000000, 'deposit' => 19000000, 'status' => 'active', 'created_by' => 4, 'start' => 3],
            ['property_id' => 3, 'client_id' => 2, 'total_amount' => 55000000, 'deposit' => 11000000, 'status' => 'pending_approval', 'created_by' => 4, 'start' => 1],
            ['property_id' => 11, 'client_id' => 7, 'total_amount' => 120000000, 'deposit' => 24000000, 'status' => 'active', 'created_by' => 3, 'start' => 5],
        ];

        $propertyIds = [];
        foreach ($contracts as $c) {
            $contract = Contract::create([
                'contract_number' => $numbers->contractNumber(),
                'property_id' => $c['property_id'],
                'client_id' => $c['client_id'],
                'type' => 'sale',
                'status' => $c['status'],
                'start_date' => now()->subMonths($c['start']),
                'total_amount' => $c['total_amount'],
                'deposit_amount' => $c['deposit'],
                'created_by' => $c['created_by'],
            ]);

            // Deposit payment
            ContractPayment::create([
                'contract_id' => $contract->id,
                'amount' => $c['deposit'],
                'payment_date' => now()->subMonths($c['start']),
                'payment_method' => ['bank_transfer', 'mobile_money', 'cash'][rand(0, 2)],
                'status' => 'verified',
                'verified_at' => now()->subMonths($c['start']),
                'received_by' => $c['created_by'],
            ]);

            // Additional payments for active contracts
            if ($c['status'] === 'active') {
                $monthsSinceStart = $c['start'];
                $installments = min($monthsSinceStart - 1, rand(1, 3));
                for ($i = 1; $i <= $installments; $i++) {
                    ContractPayment::create([
                        'contract_id' => $contract->id,
                        'amount' => $c['deposit'] / 2,
                        'payment_date' => now()->subMonths($c['start'] - $i),
                        'payment_method' => ['bank_transfer', 'mobile_money', 'cash'][rand(0, 2)],
                        'status' => 'verified',
                        'verified_at' => now()->subMonths($c['start'] - $i),
                        'received_by' => $c['created_by'],
                    ]);
                }
            }

            $propertyIds[] = $c['property_id'];
        }

        // Mark some properties as sold
        Property::whereIn('id', [2, 5])->update(['status' => 'sold']);
        Property::where('id', 8)->update(['status' => 'reserved']);

        // Commissions for employees
        $employeeIds = [1, 2, 3, 5, 7, 9];
        $contractIds = Contract::whereIn('status', ['active', 'completed', 'pending_approval'])->pluck('id');
        foreach ($contractIds as $cid) {
            foreach ($employeeIds as $eid) {
                if (rand(0, 1)) continue;
                Commission::create([
                    'employee_id' => $eid,
                    'deal_id' => $cid,
                    'deal_type' => Contract::class,
                    'commission_rate' => rand(1, 5),
                    'commission_amount' => rand(500000, 5000000),
                    'status' => ['pending', 'approved', 'paid'][rand(0, 2)],
                    'paid_at' => rand(0, 1) ? now()->subDays(rand(1, 60)) : null,
                    'approved_by' => 1,
                ]);
            }
        }
    }
}
