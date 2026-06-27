<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Expense;
use App\Models\Lead;
use App\Models\Property;
use App\Services\NumberGeneratorService;
use Illuminate\Database\Seeder;

class AnalyticsDataSeeder extends Seeder
{
    public function run(NumberGeneratorService $numbers): void
    {
        $this->seedMoreContracts($numbers);
        $this->seedMorePayments();
        $this->seedMoreExpenses();
        $this->seedMoreLeads();
        $this->seedAgentContractsAndLeads($numbers);
        $this->updatePropertyStatuses();
    }

    private function seedMoreContracts(NumberGeneratorService $numbers): void
    {
        // Add contracts on Mwanza (proj=5, branch=3) and more on other branches
        $newContracts = [
            ['property_id' => 12, 'client_id' => 8, 'total' => 78000000, 'deposit' => 15000000, 'created_by' => 3, 'start_months' => 4, 'status' => 'active'],
            ['property_id' => 13, 'client_id' => 9, 'total' => 145000000, 'deposit' => 29000000, 'created_by' => 5, 'start_months' => 3, 'status' => 'active'],
            ['property_id' => 6, 'client_id' => 3, 'total' => 110000000, 'deposit' => 22000000, 'created_by' => 4, 'start_months' => 2, 'status' => 'active'],
            ['property_id' => 9, 'client_id' => 4, 'total' => 85000000, 'deposit' => 17000000, 'created_by' => 6, 'start_months' => 5, 'status' => 'active'],
        ];

        foreach ($newContracts as $c) {
            $contract = Contract::create([
                'contract_number' => $numbers->contractNumber(),
                'property_id' => $c['property_id'],
                'client_id' => $c['client_id'],
                'type' => 'sale',
                'status' => $c['status'],
                'start_date' => now()->subMonths($c['start_months']),
                'total_amount' => $c['total'],
                'deposit_amount' => $c['deposit'],
                'created_by' => $c['created_by'],
            ]);

            // Deposit payment
            ContractPayment::create([
                'contract_id' => $contract->id,
                'amount' => $c['deposit'],
                'payment_date' => now()->subMonths($c['start_months']),
                'payment_method' => ['bank_transfer', 'mobile_money', 'cash'][rand(0, 2)],
                'status' => 'verified',
                'verified_at' => now()->subMonths($c['start_months']),
                'received_by' => $c['created_by'],
            ]);
        }
    }

    private function seedMorePayments(): void
    {
        // Add monthly installment payments to active contracts across Jan-Jun
        $activeContracts = Contract::with('property.project')
            ->whereIn('status', ['active', 'completed'])
            ->get();

        foreach ($activeContracts as $contract) {
            $existingMonths = ContractPayment::where('contract_id', $contract->id)
                ->whereYear('payment_date', 2026)
                ->get()
                ->map(fn($p) => (int) $p->payment_date->month)
                ->toArray();

            for ($m = 1; $m <= 6; $m++) {
                if (in_array($m, $existingMonths)) continue;

                $installmentAmount = round($contract->total_amount * 0.08);
                ContractPayment::create([
                    'contract_id' => $contract->id,
                    'amount' => $installmentAmount,
                    'payment_date' => now()->year(2026)->month($m)->day(rand(5, 28)),
                    'payment_method' => ['bank_transfer', 'mobile_money', 'cash'][rand(0, 2)],
                    'status' => 'verified',
                    'verified_at' => now()->year(2026)->month($m)->day(rand(5, 28)),
                    'received_by' => $contract->created_by ?? 1,
                ]);
            }
        }
    }

    private function seedMoreExpenses(): void
    {
        $categories = ['Marketing', 'Utilities', 'Transport', 'Office Supplies', 'Maintenance', 'Food & Entertainment', 'Salaries'];
        $descriptions = [
            'Marketing' => ['Facebook Ads Campaign', 'Google Ads', 'Billboard Rental', 'Brochure Printing', 'TV Commercial', 'Radio Ad', 'Social Media Boosting'],
            'Utilities' => ['Electricity Bill', 'Water Bill', 'Internet Service', 'Phone Airtime', 'Office Generator Fuel'],
            'Transport' => ['Fuel Reimbursement', 'Client Site Visit Transport', 'Staff Bus Fare', 'Vehicle Maintenance', 'Car Rental for Clients'],
            'Office Supplies' => ['Printer Toner', 'Stationery', 'Office Furniture', 'Cleaning Supplies', 'Water Dispenser'],
            'Maintenance' => ['AC Repair', 'Plumbing Fix', 'Painting', 'Electrical Repairs', 'Building Maintenance'],
            'Food & Entertainment' => ['Client Lunch Meeting', 'Staff Team Lunch', 'Office Snacks', 'Refreshments', 'Client Dinner'],
            'Salaries' => ['Monthly Salary - Admin', 'Monthly Salary - Sales', 'Commission Payouts', 'Overtime Pay'],
        ];

        $branchIds = [1, 2, 3, 4, 5, 6];
        $now = now();

        for ($m = 1; $m <= (int) $now->month; $m++) {
            foreach ($branchIds as $bi) {
                $existingCount = Expense::where('branch_id', $bi)
                    ->whereYear('incurred_date', $now->year)
                    ->whereMonth('incurred_date', $m)
                    ->count();

                if ($existingCount >= 3) continue;

                $cat = $categories[array_rand($categories)];
                $desc = $descriptions[$cat][array_rand($descriptions[$cat])];
                Expense::create([
                    'branch_id' => $bi,
                    'category' => $cat,
                    'description' => $desc . ' - ' . now()->month($m)->format('M Y'),
                    'amount' => rand(150000, 5000000),
                    'incurred_date' => now()->month($m)->startOfMonth()->addDays(rand(1, 25)),
                    'created_by' => rand(1, 5),
                ]);
            }
        }
    }

    private function seedMoreLeads(): void
    {
        $stages = ['new', 'contacted', 'interested', 'negotiating', 'reserved'];
        $moreLeads = [
            ['Esther', 'Mkude', '+255713300020', 'website', 'negotiating', 3, 'Looking for commercial space in Mwanza city center', 60000000, 100000000, 'Mwanza'],
            ['John', 'Komba', '+255713300021', 'referral', 'interested', 4, 'Referred by Happy. Wants 2-bed apartment in Dar.', 35000000, 55000000, 'Dar es Salaam'],
            ['Mariam', 'Abdallah', '+255713300022', 'walk_in', 'new', 5, 'Walked into office. Looking for plot in Kigamboni.', 25000000, 40000000, 'Dar es Salaam'],
            ['Hussein', 'Omar', '+255713300023', 'social_media', 'contacted', 2, 'Saw Instagram ad. Wants villa in Zanzibar.', 150000000, 300000000, 'Zanzibar'],
            ['Joyce', 'Mhina', '+255713300024', 'call', 'interested', 3, 'Called inquiry. Looking for investment property.', 40000000, 80000000, 'Arusha'],
            ['Emmanuel', 'Shayo', '+255713300025', 'website', 'reserved', 4, 'Reserved plot via website, coming to office.', 30000000, 45000000, 'Dar es Salaam'],
            ['Aisha', 'Juma', '+255713300026', 'referral', 'new', 5, 'Referred by brother. Wants 3-bed house.', 50000000, 70000000, 'Dar es Salaam'],
            ['David', 'Mushi', '+255713300027', 'social_media', 'interested', 6, 'Facebook lead. Looking for luxury property.', 200000000, 350000000, 'Zanzibar'],
            ['Sarah', 'Lema', '+255713300028', 'walk_in', 'negotiating', 4, 'Negotiating price for office space.', 80000000, 120000000, 'Dar es Salaam'],
            ['Patrick', 'Ng\'walima', '+255713300029', 'call', 'new', 2, 'Cold call. Interested in plots in Mwanza.', 20000000, 35000000, 'Mwanza'],
        ];

        foreach ($moreLeads as $ld) {
            Lead::create([
                'first_name' => $ld[0], 'last_name' => $ld[1], 'phone' => $ld[2],
                'source' => $ld[3], 'stage' => $ld[4], 'assigned_to' => $ld[5],
                'notes' => $ld[6], 'budget_min' => $ld[7], 'budget_max' => $ld[8],
                'preferred_region' => $ld[9],
            ]);
        }
    }

    private function seedAgentContractsAndLeads(NumberGeneratorService $numbers): void
    {
        // Contracts by agent users (8=Juma/branch_manager, 9=Asha/sales_officer, 12=Baraka/site_officer)
        $agentContracts = [
            ['property_id' => 1, 'client_id' => 2, 'total' => 95000000, 'deposit' => 19000000, 'created_by' => 8, 'start_months' => 3, 'status' => 'active'],
            ['property_id' => 4, 'client_id' => 3, 'total' => 72000000, 'deposit' => 14000000, 'created_by' => 9, 'start_months' => 2, 'status' => 'active'],
            ['property_id' => 6, 'client_id' => 4, 'total' => 135000000, 'deposit' => 27000000, 'created_by' => 12, 'start_months' => 4, 'status' => 'active'],
        ];

        foreach ($agentContracts as $c) {
            $contract = Contract::create([
                'contract_number' => $numbers->contractNumber(),
                'property_id' => $c['property_id'],
                'client_id' => $c['client_id'],
                'type' => 'sale',
                'status' => $c['status'],
                'start_date' => now()->subMonths($c['start_months']),
                'total_amount' => $c['total'],
                'deposit_amount' => $c['deposit'],
                'created_by' => $c['created_by'],
            ]);

            ContractPayment::create([
                'contract_id' => $contract->id,
                'amount' => $c['deposit'],
                'payment_date' => now()->subMonths($c['start_months']),
                'payment_method' => ['bank_transfer', 'mobile_money', 'cash'][rand(0, 2)],
                'status' => 'verified',
                'verified_at' => now()->subMonths($c['start_months']),
                'received_by' => $c['created_by'],
            ]);
        }

        // Assign some existing leads to agent users
        $agentUserIds = [8, 9, 12];
        $leads = Lead::whereNull('assigned_to')->orWhere('assigned_to', 6)
            ->orWhere('assigned_to', 5)->orWhere('assigned_to', 3)
            ->take(6)->get();
        foreach ($leads as $i => $lead) {
            $lead->update(['assigned_to' => $agentUserIds[$i % 3]]);
        }

        // Additional leads assigned to agents
        $agentLeads = [
            ['Robert', 'Mushi', '+255713300030', 'website', 'interested', 8, 'Looking for affordable plot in Dar.', 20000000, 35000000, 'Dar es Salaam'],
            ['Catherine', 'Lema', '+255713300031', 'referral', 'negotiating', 9, 'Referred by client. Wants 3-bed house.', 50000000, 75000000, 'Dar es Salaam'],
            ['Hamisi', 'Abdallah', '+255713300032', 'call', 'new', 12, 'Called after seeing billboard. Wants villa.', 100000000, 200000000, 'Dar es Salaam'],
            ['Monica', 'Shayo', '+255713300033', 'social_media', 'contacted', 8, 'Instagram lead. Looking for commercial plot.', 40000000, 60000000, 'Arusha'],
            ['Oscar', 'Kaaya', '+255713300034', 'walk_in', 'interested', 9, 'Walked in. Wants residential plot in Mwanza.', 25000000, 40000000, 'Mwanza'],
            ['Grace', 'Mkono', '+255713300035', 'website', 'new', 12, 'Website inquiry. Investment property.', 60000000, 100000000, 'Zanzibar'],
        ];
        foreach ($agentLeads as $ld) {
            Lead::create([
                'first_name' => $ld[0], 'last_name' => $ld[1], 'phone' => $ld[2],
                'source' => $ld[3], 'stage' => $ld[4], 'assigned_to' => $ld[5],
                'notes' => $ld[6], 'budget_min' => $ld[7], 'budget_max' => $ld[8],
                'preferred_region' => $ld[9],
            ]);
        }
    }

    private function updatePropertyStatuses(): void
    {
        // Mark more properties for realistic portfolio distribution
        Property::whereIn('id', [7, 9])->update(['status' => 'reserved']);
        Property::whereIn('id', [4, 13])->update(['status' => 'sold']);
    }

}
