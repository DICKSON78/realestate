<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    protected array $roleMap = [
        'super_admin' => 'super_admin',
        'ceo' => 'director',
        'director' => 'director',
        'branch_manager' => 'branch_manager',
        'sales_manager' => 'sales_manager',
        'agent' => 'agent',
        'sales_officer' => 'agent',
        'site_officer' => 'site_officer',
        'receptionist' => 'receptionist',
        'accountant' => 'accountant',
        'marketing_manager' => 'marketing_manager',
        'legal_officer' => 'legal_officer',
        'property_manager' => 'property_manager',
        'inspector' => 'inspector',
        'valuer' => 'valuer',
        'customer_support' => 'customer_support',
        'client' => 'client',
    ];

    public function run(): void
    {
        $users = [
            // HQ Staff (branch_id = 1)
            ['name' => 'Super Admin', 'email' => 'admin@rems.co.tz', 'phone' => '+255712111001', 'role' => 'super_admin', 'branch_id' => 1],
            ['name' => 'CEO Tanzania', 'email' => 'ceo@rems.co.tz', 'phone' => '+255712111002', 'role' => 'ceo', 'branch_id' => 1],
            ['name' => 'Grace Lema', 'email' => 'grace@rems.co.tz', 'phone' => '+255712111006', 'role' => 'legal_officer', 'branch_id' => 1],
            ['name' => 'Hussein Ali', 'email' => 'hussein@rems.co.tz', 'phone' => '+255712111007', 'role' => 'accountant', 'branch_id' => 1],
            ['name' => 'Neema Joseph', 'email' => 'neema@rems.co.tz', 'phone' => '+255712111008', 'role' => 'customer_support', 'branch_id' => 1],
            ['name' => 'Micheal Peter', 'email' => 'micheal@rems.co.tz', 'phone' => '+255712111010', 'role' => 'marketing_manager', 'branch_id' => 1],
            ['name' => 'Sarah John', 'email' => 'sarah@rems.co.tz', 'phone' => '+255712111011', 'role' => 'property_manager', 'branch_id' => 1],

            // Arusha Branch (branch_id = 2)
            ['name' => 'Juma Mwinyi', 'email' => 'juma@rems.co.tz', 'phone' => '+255712111003', 'role' => 'branch_manager', 'branch_id' => 2],
            ['name' => 'Asha Mohamed', 'email' => 'asha@rems.co.tz', 'phone' => '+255712111004', 'role' => 'sales_officer', 'branch_id' => 2],
            ['name' => 'Peter Kilonzo', 'email' => 'peter@rems.co.tz', 'phone' => '+255712111012', 'role' => 'sales_manager', 'branch_id' => 2],
            ['name' => 'Mariam Hassan', 'email' => 'mariam@rems.co.tz', 'phone' => '+255712111013', 'role' => 'receptionist', 'branch_id' => 2],

            // Mwanza Branch (branch_id = 3)
            ['name' => 'Baraka Mushi', 'email' => 'baraka@rems.co.tz', 'phone' => '+255712111005', 'role' => 'site_officer', 'branch_id' => 3],

            // Client
            ['name' => 'Client Demo', 'email' => 'client@rems.co.tz', 'phone' => '+255712111009', 'role' => 'client', 'branch_id' => 1],
        ];

        foreach ($users as $data) {
            $user = User::create([...$data, 'password' => Hash::make('password')]);
            if ($spatieRole = $this->roleMap[$data['role']] ?? null) {
                $user->assignRole($spatieRole);
            }
        }

        // Create client record for the client user
        if ($clientUser = User::where('email', 'client@rems.co.tz')->first()) {
            Client::firstOrCreate(
                ['user_id' => $clientUser->id],
                [
                    'first_name' => 'Client',
                    'last_name' => 'Demo',
                    'email' => 'client@rems.co.tz',
                    'phone' => '+255712111009',
                    'country_code' => '+255',
                    'status' => 'active',
                ]
            );
        }
    }
}
