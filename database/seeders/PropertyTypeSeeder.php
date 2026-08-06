<?php

namespace Database\Seeders;

use App\Models\PropertyType;
use Illuminate\Database\Seeder;

class PropertyTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['Residential Plot', 'residential-plot', 'Land zoned for residential development'],
            ['Commercial Plot', 'commercial-plot', 'Land zoned for commercial use'],
            ['Agricultural Land', 'agricultural-land', 'Farmland and agricultural property'],
            ['Apartment', 'apartment', 'Multi-unit residential building'],
            ['Bungalow', 'bungalow', 'Single-story family home'],
            ['Villa', 'villa', 'Luxury standalone home'],
            ['Mansion', 'mansion', 'Large luxury residential property'],
            ['Office Space', 'office-space', 'Commercial office property'],
            ['Shop', 'shop', 'Retail shop space'],
            ['Warehouse', 'warehouse', 'Industrial storage facility'],
        ];

        foreach ($types as $t) {
            PropertyType::firstOrCreate(['slug' => $t[1]], ['name' => $t[0], 'description' => $t[2]]);
        }
    }
}
