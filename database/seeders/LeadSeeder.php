<?php

namespace Database\Seeders;

use App\Models\Lead;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $leads = [
            ['Joseph', 'Mkude', '+255713300001', 'website', 'new', 4, 'Interested in residential plots in Kigamboni', 15000000, 30000000, 'Dar es Salaam'],
            ['Angel', 'Mwaikambo', '+255713300002', 'referral', 'contacted', 4, 'Referred by client John Mushi. Looking for 2-bed apartment.', 35000000, 50000000, 'Dar es Salaam'],
            ['Hamza', 'Suleiman', '+255713300003', 'social_media', 'interested', 4, 'Saw our Instagram post. Interested in Zanzibar villas.', 50000000, 100000000, 'Zanzibar'],
            ['Rose', 'Mapunda', '+255713300004', 'walk_in', 'site_visit_scheduled', 4, 'Walked into office. Scheduled site visit for Mivumoni.', 70000000, 90000000, 'Dar es Salaam'],
            ['Dr. James', 'Mbotela', '+255713300005', 'website', 'new', 4, 'Looking for commercial investment property.', 80000000, 200000000, 'Arusha'],
        ];

        foreach ($leads as $l) {
            Lead::create([
                'first_name' => $l[0], 'last_name' => $l[1], 'phone' => $l[2],
                'source' => $l[3], 'stage' => $l[4], 'assigned_to' => $l[5],
                'notes' => $l[6], 'budget_min' => $l[7], 'budget_max' => $l[8],
                'preferred_region' => $l[9],
            ]);
        }
    }
}
