<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $dodoma = Branch::firstOrCreate(
            ['name' => 'Dodoma'],
            [
                'type' => 'head_office',
                'region' => 'Dodoma',
                'district' => 'Dodoma City',
                'address' => 'Dodoma',
                'phone' => '+255712000001',
                'email' => 'hq@rems.co.tz',
            ]
        );

        Branch::firstOrCreate(
            ['name' => 'Arusha'],
            [
                'type' => 'branch',
                'parent_id' => $dodoma->id,
                'region' => 'Arusha',
                'district' => 'Arusha City',
                'address' => 'Arusha',
                'phone' => '+255712000002',
                'email' => 'arusha@rems.co.tz',
            ]
        );
    }
}
