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
            ProjectSeeder::class,
            ClientSeeder::class,
            PropertySeeder::class,
            PropertyImageSeeder::class,
            ContractSeeder::class,
            SiteVisitSeeder::class,
            LeadSeeder::class,
            EmployeeSeeder::class,
            AttendanceSeeder::class,
            LeaveSeeder::class,
            PayrollSeeder::class,
            ReportDataSeeder::class,
            BlogPostSeeder::class,
        ]);
    }
}
