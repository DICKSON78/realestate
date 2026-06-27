<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Kigamboni Smart City',
                'slug' => 'kigamboni-smart-city',
                'description' => 'A modern smart city development in Kigamboni, Dar es Salaam with residential and commercial plots.',
                'region' => 'Dar es Salaam',
                'district' => 'Kigamboni',
                'ward' => 'Kibada',
                'branch_id' => 5,
                'status' => 'active',
                'start_date' => '2024-01-15',
                'coordinates' => json_encode([-6.8229, 39.3161]),
                'is_featured' => true,
            ],
            [
                'name' => 'Mivumoni Estate',
                'slug' => 'mivumoni-estate',
                'description' => 'Affordable housing estate with modern bungalows in Mivumoni, Dar es Salaam.',
                'region' => 'Dar es Salaam',
                'district' => 'Kinondoni',
                'ward' => 'Mivumoni',
                'branch_id' => 2,
                'status' => 'active',
                'start_date' => '2024-03-01',
                'is_featured' => true,
            ],
            [
                'name' => 'Zanzibar Beach Resort',
                'slug' => 'zanzibar-beach-resort',
                'description' => 'Luxury beachfront villas and commercial plots in Zanzibar.',
                'region' => 'Zanzibar Urban/West',
                'district' => 'Mjini',
                'ward' => 'Fumba',
                'branch_id' => 6,
                'status' => 'active',
                'start_date' => '2024-06-01',
                'is_featured' => true,
            ],
            [
                'name' => 'Arusha Eco-City',
                'slug' => 'arusha-eco-city',
                'description' => 'Eco-friendly residential and commercial development in Arusha.',
                'region' => 'Arusha',
                'district' => 'Arusha City',
                'ward' => 'Ngaramtoni',
                'branch_id' => 4,
                'status' => 'active',
                'start_date' => '2024-09-01',
            ],
            [
                'name' => 'Mwanza Lakeside Estate',
                'slug' => 'mwanza-lakeside-estate',
                'description' => 'Lake Victoria waterfront residential plots and villas.',
                'region' => 'Mwanza',
                'district' => 'Nyamagana',
                'ward' => 'Kirumba',
                'branch_id' => 3,
                'status' => 'active',
                'start_date' => '2024-04-01',
            ],
        ];

        foreach ($projects as $p) {
            Project::create($p);
        }
    }
}
