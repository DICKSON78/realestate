<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Database\Seeder;

class ProjectPlotDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure property types exist
        if (PropertyType::count() === 0) {
            PropertyType::insert([
                ['name' => 'Residential Plot', 'slug' => 'residential-plot'],
                ['name' => 'Commercial Plot', 'slug' => 'commercial-plot'],
                ['name' => 'Mixed Use', 'slug' => 'mixed-use'],
            ]);
        }

        $residentialType = PropertyType::where('slug', 'residential-plot')->first()->id;
        $commercialType = PropertyType::where('slug', 'commercial-plot')->first()->id;

        // ─── Project 1: Mikocheni Green Estate (HQ / branch_id=1) ───
        $project1 = Project::firstOrCreate(
            ['name' => 'Mikocheni Green Estate'],
            [
                'slug' => 'mikocheni-green-estate',
                'description' => 'Modern residential estate in Mikocheni, Dar es Salaam. 15 hectares of premium residential plots with road access, water, and electricity.',
                'region' => 'Dar es Salaam',
                'district' => 'Kinondoni',
                'ward' => 'Mikocheni',
                'branch_id' => 1,
                'status' => 'active',
                'is_featured' => true,
            ]
        );

        $plots1 = [
            ['plot_number' => 'A01', 'size' => 400, 'price' => 45000000, 'latitude' => -6.77700, 'longitude' => 39.21800, 'status' => 'available'],
            ['plot_number' => 'A02', 'size' => 400, 'price' => 45000000, 'latitude' => -6.77700, 'longitude' => 39.21880, 'status' => 'available'],
            ['plot_number' => 'A03', 'size' => 450, 'price' => 50000000, 'latitude' => -6.77700, 'longitude' => 39.21960, 'status' => 'reserved'],
            ['plot_number' => 'A04', 'size' => 450, 'price' => 50000000, 'latitude' => -6.77700, 'longitude' => 39.22040, 'status' => 'available'],
            ['plot_number' => 'A05', 'size' => 500, 'price' => 55000000, 'latitude' => -6.77700, 'longitude' => 39.22120, 'status' => 'sold'],
            ['plot_number' => 'B01', 'size' => 350, 'price' => 38000000, 'latitude' => -6.77800, 'longitude' => 39.21800, 'status' => 'available'],
            ['plot_number' => 'B02', 'size' => 350, 'price' => 38000000, 'latitude' => -6.77800, 'longitude' => 39.21880, 'status' => 'available'],
            ['plot_number' => 'B03', 'size' => 400, 'price' => 42000000, 'latitude' => -6.77800, 'longitude' => 39.21960, 'status' => 'sold'],
            ['plot_number' => 'B04', 'size' => 400, 'price' => 42000000, 'latitude' => -6.77800, 'longitude' => 39.22040, 'status' => 'reserved'],
            ['plot_number' => 'B05', 'size' => 500, 'price' => 58000000, 'latitude' => -6.77800, 'longitude' => 39.22120, 'status' => 'available'],
            ['plot_number' => 'C01', 'size' => 600, 'price' => 65000000, 'latitude' => -6.77900, 'longitude' => 39.21800, 'status' => 'available'],
            ['plot_number' => 'C02', 'size' => 600, 'price' => 65000000, 'latitude' => -6.77900, 'longitude' => 39.21880, 'status' => 'sold'],
            ['plot_number' => 'C03', 'size' => 550, 'price' => 60000000, 'latitude' => -6.77900, 'longitude' => 39.21960, 'status' => 'available'],
            ['plot_number' => 'C04', 'size' => 550, 'price' => 60000000, 'latitude' => -6.77900, 'longitude' => 39.22040, 'status' => 'reserved'],
            ['plot_number' => 'C05', 'size' => 700, 'price' => 78000000, 'latitude' => -6.77900, 'longitude' => 39.22120, 'status' => 'available'],
            ['plot_number' => 'D01', 'size' => 300, 'price' => 32000000, 'latitude' => -6.78000, 'longitude' => 39.21800, 'status' => 'available'],
            ['plot_number' => 'D02', 'size' => 300, 'price' => 32000000, 'latitude' => -6.78000, 'longitude' => 39.21880, 'status' => 'sold'],
            ['plot_number' => 'D03', 'size' => 350, 'price' => 37000000, 'latitude' => -6.78000, 'longitude' => 39.21960, 'status' => 'available'],
            ['plot_number' => 'D04', 'size' => 350, 'price' => 37000000, 'latitude' => -6.78000, 'longitude' => 39.22040, 'status' => 'available'],
            ['plot_number' => 'D05', 'size' => 400, 'price' => 44000000, 'latitude' => -6.78000, 'longitude' => 39.22120, 'status' => 'available'],
        ];

        foreach ($plots1 as $i => $p) {
            Property::firstOrCreate(
                ['project_id' => $project1->id, 'plot_number' => $p['plot_number']],
                [
                    'property_id' => 'PROP-MG-' . $p['plot_number'],
                    'name' => "Plot {$p['plot_number']} — Mikocheni Green Estate",
                    'property_type_id' => $residentialType,
                    'region' => 'Dar es Salaam',
                    'district' => 'Kinondoni',
                    'ward' => 'Mikocheni',
                    'category' => 'land',
                    'price' => $p['price'],
                    'size' => $p['size'],
                    'size_unit' => 'sqm',
                    'latitude' => $p['latitude'],
                    'longitude' => $p['longitude'],
                    'status' => $p['status'],
                    'description' => "Residential plot {$p['plot_number']} in Mikocheni Green Estate. {$p['size']} sqm. Prime location with road access.",
                    'features' => json_encode(['water' => true, 'electricity' => true, 'road_access' => true]),
                    'listed_by' => 1,
                ]
            );
        }

        // ─── Project 2: Kigamboni Beachfront (HQ / branch_id=1) ───
        $project2 = Project::firstOrCreate(
            ['name' => 'Kigamboni Beachfront Plots'],
            [
                'slug' => 'kigamboni-beachfront-plots',
                'description' => 'Premium beachfront plots in Kigamboni. 8 hectares with ocean views, suitable for residential and commercial developments.',
                'region' => 'Dar es Salaam',
                'district' => 'Kigamboni',
                'ward' => 'Vijibweni',
                'branch_id' => 1,
                'status' => 'active',
                'is_featured' => true,
            ]
        );

        $plots2 = [
            ['plot_number' => 'KF-01', 'size' => 500, 'price' => 85000000, 'latitude' => -6.85000, 'longitude' => 39.30000, 'status' => 'available', 'type' => $residentialType],
            ['plot_number' => 'KF-02', 'size' => 500, 'price' => 85000000, 'latitude' => -6.85050, 'longitude' => 39.30050, 'status' => 'available', 'type' => $residentialType],
            ['plot_number' => 'KF-03', 'size' => 600, 'price' => 95000000, 'latitude' => -6.85100, 'longitude' => 39.30100, 'status' => 'reserved', 'type' => $residentialType],
            ['plot_number' => 'KF-04', 'size' => 600, 'price' => 95000000, 'latitude' => -6.85150, 'longitude' => 39.30150, 'status' => 'sold', 'type' => $residentialType],
            ['plot_number' => 'KF-05', 'size' => 450, 'price' => 75000000, 'latitude' => -6.85200, 'longitude' => 39.30200, 'status' => 'available', 'type' => $residentialType],
            ['plot_number' => 'KC-01', 'size' => 800, 'price' => 150000000, 'latitude' => -6.85020, 'longitude' => 39.29950, 'status' => 'available', 'type' => $commercialType],
            ['plot_number' => 'KC-02', 'size' => 1000, 'price' => 200000000, 'latitude' => -6.85120, 'longitude' => 39.30000, 'status' => 'available', 'type' => $commercialType],
        ];

        foreach ($plots2 as $p) {
            $type = $p['type'];
            Property::firstOrCreate(
                ['project_id' => $project2->id, 'plot_number' => $p['plot_number']],
                [
                    'property_id' => 'PROP-KB-' . $p['plot_number'],
                    'name' => "Plot {$p['plot_number']} — Kigamboni Beachfront",
                    'property_type_id' => $type,
                    'region' => 'Dar es Salaam',
                    'district' => 'Kigamboni',
                    'ward' => 'Vijibweni',
                    'category' => 'land',
                    'price' => $p['price'],
                    'size' => $p['size'],
                    'size_unit' => 'sqm',
                    'latitude' => $p['latitude'],
                    'longitude' => $p['longitude'],
                    'status' => $p['status'],
                    'description' => "Plot {$p['plot_number']} in Kigamboni Beachfront. {$p['size']} sqm. Ocean view.",
                    'features' => json_encode(['ocean_view' => true, 'road_access' => true]),
                    'listed_by' => 1,
                ]
            );
        }

        $this->command->info('✅ Created ' . count($plots1) . ' plots for Mikocheni Green Estate');
        $this->command->info('✅ Created ' . count($plots2) . ' plots for Kigamboni Beachfront Plots');
        $this->command->info("✅ Total: " . Property::whereIn('project_id', [$project1->id, $project2->id])->count() . " plots with coordinates");
    }
}
