<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $headOffice = Branch::create([
            'name' => 'Head Office - Dar es Salaam',
            'type' => 'head_office',
            'region' => 'Dar es Salaam',
            'district' => 'Ilala',
            'address' => 'Samora Avenue, Plot 123',
            'phone' => '+255712000001',
            'email' => 'headoffice@rems.co.tz',
        ]);

        Branch::create([
            'name' => 'Dar es Salaam Regional Branch',
            'type' => 'regional',
            'parent_id' => $headOffice->id,
            'region' => 'Dar es Salaam',
            'district' => 'Kinondoni',
            'address' => 'Mikocheni, Mwai Kibaki Road',
            'phone' => '+255712000002',
            'email' => 'dar@rems.co.tz',
        ]);

        Branch::create([
            'name' => 'Mwanza Regional Branch',
            'type' => 'regional',
            'parent_id' => $headOffice->id,
            'region' => 'Mwanza',
            'district' => 'Nyamagana',
            'address' => 'Kenya Road, Mwanza City',
            'phone' => '+255712000003',
            'email' => 'mwanza@rems.co.tz',
        ]);

        Branch::create([
            'name' => 'Arusha Regional Branch',
            'type' => 'regional',
            'parent_id' => $headOffice->id,
            'region' => 'Arusha',
            'district' => 'Arusha City',
            'address' => 'Sokoni Road, Arusha',
            'phone' => '+255712000004',
            'email' => 'arusha@rems.co.tz',
        ]);

        Branch::create([
            'name' => 'Kigamboni Site Office',
            'type' => 'site_office',
            'parent_id' => 2,
            'region' => 'Dar es Salaam',
            'district' => 'Kigamboni',
            'address' => 'Kigamboni Ferry Area',
            'phone' => '+255712000005',
        ]);

        Branch::create([
            'name' => 'Zanzibar Regional Branch',
            'type' => 'regional',
            'parent_id' => $headOffice->id,
            'region' => 'Zanzibar Urban/West',
            'district' => 'Mjini',
            'address' => 'Stone Town, Zanzibar',
            'phone' => '+255712000006',
            'email' => 'zanzibar@rems.co.tz',
        ]);
    }
}
