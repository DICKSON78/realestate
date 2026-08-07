<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LocationSeeder::class,
            RoleAndPermissionSeeder::class,
            BranchSeeder::class,
            UserSeeder::class,
            PropertyTypeSeeder::class,
            KikweSeeder::class,
            ChartOfAccountSeeder::class,
            PaymentChannelSeeder::class,
            BankAccountSeeder::class,
        ]);
    }
}
