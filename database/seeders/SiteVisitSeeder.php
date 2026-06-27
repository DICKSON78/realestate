<?php

namespace Database\Seeders;

use App\Models\SiteVisit;
use App\Services\NumberGeneratorService;
use Illuminate\Database\Seeder;

class SiteVisitSeeder extends Seeder
{
    public function run(NumberGeneratorService $numbers): void
    {
        SiteVisit::create([
            'visit_number' => $numbers->visitNumber(),
            'property_id' => 1, 'client_id' => 6,
            'assigned_officer' => 5, 'scheduled_by' => 4,
            'scheduled_date' => now()->addDays(2),
            'scheduled_time' => now()->setTime(10, 0),
            'status' => 'scheduled',
            'notes' => 'Client interested in buying a plot in Kigamboni.',
        ]);

        SiteVisit::create([
            'visit_number' => $numbers->visitNumber(),
            'property_id' => 5, 'client_id' => 7,
            'assigned_officer' => 5, 'scheduled_by' => 4,
            'scheduled_date' => now()->addDays(5),
            'scheduled_time' => now()->setTime(14, 0),
            'status' => 'scheduled',
            'notes' => 'Family looking for 3-bedroom bungalow.',
        ]);

        SiteVisit::create([
            'visit_number' => $numbers->visitNumber(),
            'property_id' => 8, 'client_id' => 5,
            'assigned_officer' => 5, 'scheduled_by' => 4,
            'scheduled_date' => now()->addDays(7),
            'scheduled_time' => now()->setTime(9, 30),
            'status' => 'scheduled',
            'notes' => 'Client interested in beachfront investment property.',
        ]);

        SiteVisit::create([
            'visit_number' => $numbers->visitNumber(),
            'property_id' => 6, 'client_id' => 1,
            'assigned_officer' => 5, 'scheduled_by' => 4,
            'scheduled_date' => now()->subDays(5),
            'scheduled_time' => now()->setTime(11, 0),
            'status' => 'completed',
            'feedback' => 'Client was satisfied with the villa. Ready to proceed with purchase.',
        ]);
    }
}
