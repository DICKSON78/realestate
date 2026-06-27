<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['John', 'Mushi', 'john.mushi@email.com', '+255712200001', 'Dar es Salaam', 'Kinondoni'],
            ['Hadija', 'Khamis', 'hadija.khamis@email.com', '+255712200002', 'Dar es Salaam', 'Ilala'],
            ['Peter', 'Lema', 'peter.lema@email.com', '+255712200003', 'Arusha', 'Arusha City'],
            ['Mariam', 'Juma', 'mariam.juma@email.com', '+255712200004', 'Mwanza', 'Nyamagana'],
            ['Abdul', 'Rashid', 'abdul.rashid@email.com', '+255712200005', 'Zanzibar', 'Mjini'],
            ['Sarah', 'Mbwana', 'sarah.mbwana@email.com', '+255712200006', 'Dar es Salaam', 'Kigamboni'],
            ['Emmanuel', 'Ngowi', 'emmanuel.ngowi@email.com', '+255712200007', 'Dar es Salaam', 'Temeke'],
            ['Amina', 'Salim', 'amina.salim@email.com', '+255712200008', 'Zanzibar', 'Mjini', null, 'lead'],
        ];

        foreach ($clients as $c) {
            Client::create([
                'first_name' => $c[0], 'last_name' => $c[1], 'email' => $c[2], 'phone' => $c[3],
                'city' => $c[4], 'region' => $c[5], 'status' => $c[6] ?? 'active',
            ]);
        }
    }
}
