<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Contract;
use App\Models\ContractPayment;
use App\Models\Project;
use App\Models\Property;
use App\Models\PropertyType;
use App\Models\User;
use App\Services\NumberGeneratorService;
use Illuminate\Database\Seeder;

class KikweSeeder extends Seeder
{
    // [client_name, plot_no, area_sqm, price_per_sqm, total_price, time_frame, amount_paid]
    // zawadi rows use null for price_per_sqm / total_price.
    private array $rows = [
        ['Abdallah Hamad Mtey', '72', 6699, 5224, 35000000, null, null],
        ['Abdallah Rajabu Terry', '45 & 47', 10117, 7413, 75000000, null, null],
        ['Adelina Minzani Rugimbana', '219 & 220', 8432, 3557, 30000000, null, null],
        ['Agatha Gerald Manyara', '80 & 81', 10273, null, null, null, null],
        ['Amedeus Efrahimu Temu', '80', 4952, 10000, 49520000, null, null],
        ['Clara Thomas Mselle', '235 & 236', 11725, 8000, 93800000, null, null],
        ['Clarence M Kayange', '204, 205, 206, 207', 16162, 6500, 105053000, null, null],
        ['Daniel Masyaga Mwita', '216', 4784, 9000, 43056000, null, null],
        ['Davis Nathaniel Mjema & Imelda E Nyamamu', '14', 5799, 7759, 45000000, null, null],
        ['Emmanuel George Mwakajinga', '71', 6041, 4966, 30000000, null, null],
        ['Emanuel Salem, Glory Temu & Loyce Temu', '8, 9, 10, 11, 12, 13', 24256, 7500, 181920000, null, null],
        ['Emmanuel Arbogast Salema', '81', 5320, 10000, 53200000, null, null],
        ['Emmanuel Arbogast Salema', '177', 22130, 9500, 210235000, null, null],
        ['Fatuma Hassan Duale', '276', 6142, 11000, 68295000, null, null],
        ['Prosper Methew Fivawo', '45', 5211, 3262, 17000000, null, null],
        ['Frank B Ndulilo', '171 & 172', 34788, 6177, 214900000, null, null],
        ['Gaudence Mathias Assenga', '215', 5010, 9000, 45090000, null, null],
        ['Gerald Joseph Manyara', '79', 5939, null, null, null, null],
        ['Hadada Safaris Limited', '173', 12545, 14826, 186000000, null, null],
        ['Innocent Boniface Minja', '260 & 261', 11125, 13000, 144625000, null, null],
        ['Innocent Boniface Minja', '181', 20560, 10000, 205600000, null, null],
        ['Irene Joseph Mallya', '262 & 263', 13713, 11000, 150843000, null, null],
        ['Joel John Ottaru', '78', 4527, 10000, 45270000, null, null],
        ['Joseph Felix Tillya', '268 & 269', 9719, 8600, 83583400, null, null],
        ['Joseph Steven Ugomba', '67 & 68', 8120, 10000, 81200000, null, null],
        ['Jullie Nicodem Njohole', '61 & 222', 9898, 9092, 90000000, null, null],
        ['Kelvin Enos Herzon', '83, 84 & 85', 16238, 7500, 121785000, null, null],
        ['Lilian Emanuel Kaaya', '25', 5579, 6273, 35000000, null, null],
        ['Losserian Mosses & Glory Lembris', '218', 5568, 6200, 34500000, null, null],
        ['Magreth Anselm Kessy', '175', 22250, 9500, 211375000, null, null],
        ['Magreth Anselm Kessy', '243 & 245', 8193, 8500, 69640500, null, null],
        ['Naiman Jonas Sabuni & Caroline John Lugaila', '49', 4042, 6185, 25000000, null, null],
        ['Priskila Jastin Mollel', '56 & 58', 8108, 6177, 50000000, null, null],
        ['Rahma Ali Gulamhussein', '27', 4842, 10000, 48420000, null, null],
        ['Raphael S Loisolo & Veronica P Lekashu', '279 & 280', 6163, 10000, 61300000, null, null],
        ['Senorina Michael Sulle', '303', 5475, 10000, 54750000, null, null],
        ['Sylvia Festo Mlay', '208A & 208B', 2698, 7500, 20235000, null, null],
        ['Winnie Itandumi Makere', '211C', 1349, 11119, 15000000, null, null],
        ['Muraad Al-Attas', '265', 8441, 10000, 84410000, null, null],
        ['Ramadhan Rashidi Kinyaiya', '211E', 1349, 10000, 13490000, null, null],
        ['Prosper Gunze Nambaya', '59 & 60', 8120, 10000, 81200000, null, null],
        ['Vivianne Reuben Lobulu', '113, 114, 115, 116 & 117', 24958, 12500, 311975000, null, null],
        ['Mark Lyimo & Nathan Lyimo', '287', 10224, 10000, 102240000, null, null],
        ['Fredrick Mbwambo Justine', '264', 3054, 11460, 35000000, null, null],
        ['Abel Lasway', '211B', 1349, 10000, 13490000, null, null],
        ['Wilricky Edward Oisso', '266', 8293, 8440, 70000000, null, null],
        ['Sia Aron Mollel', '200, 201, 202, 203', 19076, 7076, 135000000, null, null],
        ['Deusdedit Edward Nyamamu', '311', 2278, 10000, 22780000, null, null],
        ['Humud Ibrahim Magoma', '233', 4060, 7881, 32000000, null, null],
        ['Irene Rodgers Kibakaya', '212', 4851, 8648, 41951448, null, null],
        ['Mahita Omari Mahita', '52', 5258, 8000, 42064000, null, null],
        ['Paulo Richard Mkumbo', '74', 2334, 10000, 23340000, null, null],
        ['James Peter Msenga & June John Mhina', '212, 213', 9702, 3092, 30000000, null, null],
        ['Derick Charles Kauson', '62', 3121, 9000, 28089000, null, null],
        ['Victor Abdallah Terry & Vivian Abdallah Terry', '47', 4802, 7288, 35000000, null, null],
        ['Johnson Samson Johnson', '266 & 267', 8099, 8600, 69651400, null, null],
        ['Samwel Marco Maneno', '257, 258, 273', 10655, 11000, 117205000, null, null],
        ['Jerome Simon Assey', '94', 4416, 11000, 48576000, null, null],
        ['Henry Daniel Mgoli', '92', 4495, 11000, 49445000, null, null],
        ['Levina Evaristus Lazaro', '18', 4318, 11000, 47498000, null, null],
        ['Jeremiah Oforo Mmbando', '226', 4048, 15000, 60720000, null, null],
        ['Deogratius Rugira', '285A', 8119, 7450, 60486550, null, null],
        ['Linos Mushi & Jesca Ngowi', '286', 9019, 13000, 117247000, null, null],
        ['Thomas Raphael Lobulu & Leah Assenga', '241, 242, 176', 30333, 6548, 198622312, 'DEC 2026', 75000000],
        ['Amani John Mwanga', '20 & 22', 8103, 15000, 121545000, '21/7/2026', 121545000],
    ];

    public function run(): void
    {
        $propertyType = PropertyType::firstOrCreate(['slug' => 'residential-plot'], ['name' => 'Residential Plot']);

        $branch = Branch::firstOrCreate(
            ['name' => 'Arusha'],
            ['type' => 'branch', 'region' => 'Arusha', 'district' => 'Arusha City', 'phone' => '0712000000', 'email' => 'arusha@rems.co.tz']
        );

        $project = Project::firstOrCreate(
            ['name' => 'Kikwe Plots'],
            [
                'slug' => 'kikwe-plots',
                'description' => 'Residential plots at Kikwe, Kibaha — Pwani region. Sold under the Kikwe customer chart scheme.',
                'region' => 'Pwani',
                'district' => 'Kibaha',
                'ward' => 'Kikwe',
                'branch_id' => $branch->id,
                'status' => 'active',
                'is_featured' => false,
            ]
        );

        $numberGen = app(NumberGeneratorService::class);
        $userId = User::orderBy('id')->value('id');
        $clients = [];
        $contractCount = 0;
        $plotCount = 0;

        foreach ($this->rows as $i => $row) {
            [$clientName, $plotNo, $area, $pps, $total, $timeFrame, $amountPaid] = $row;

            $client = $clients[$clientName] ??= $this->createClient($clientName, $branch->id, count($clients) + 1);

            $isGift = $total === null;

            $plot = Property::firstOrCreate(
                ['project_id' => $project->id, 'plot_number' => $plotNo],
                [
                    'property_id' => 'PROP-KIKWE-' . str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT),
                    'name' => 'Kikwe Plot ' . $plotNo,
                    'property_type_id' => $propertyType->id,
                    'region' => 'Pwani',
                    'district' => 'Kibaha',
                    'ward' => 'Kikwe',
                    'category' => 'land',
                    'price' => $isGift ? 0 : $total,
                    'price_per_sqm' => $isGift ? null : $pps,
                    'is_gift' => $isGift,
                    'size' => $area,
                    'size_unit' => 'sq_m',
                    'status' => $isGift ? 'reserved' : 'sold',
                    'description' => "Kikwe plot {$plotNo}, {$area} sqm." . ($isGift ? ' Zawadi (gift plot).' : ''),
                    'listed_by' => $userId,
                ]
            );

            $existingContractId = \Illuminate\Support\Facades\DB::table('contract_property')
                ->where('property_id', $plot->id)
                ->value('contract_id');

            if ($existingContractId) {
                $plotCount++;
                continue;
            }

            $contract = Contract::create([
                'contract_number' => $numberGen->contractNumber(),
                'property_id' => $plot->id,
                'client_id' => $client->id,
                'type' => 'sale',
                'status' => $isGift ? 'active' : 'active',
                'start_date' => now()->subMonths(1)->startOfMonth(),
                'total_amount' => $isGift ? 0 : $total,
                'deposit_amount' => 0,
                'notes' => $timeFrame ? "Time frame: {$timeFrame}" : null,
                'created_by' => $userId,
            ]);

            $contract->syncPlots([$plot->id]);

            if ($amountPaid) {
                ContractPayment::create([
                    'contract_id' => $contract->id,
                    'amount' => $amountPaid,
                    'payment_date' => now()->subDays(7),
                    'payment_method' => 'cash',
                    'reference_number' => 'KIKWE-REF-' . $contract->contract_number,
                    'status' => 'verified',
                    'received_by' => $userId,
                ]);
            }

            $contractCount++;
            $plotCount++;
        }

        $this->command->info("Kikwe import done: {$plotCount} plots, {$contractCount} contracts, " . count($clients) . " clients.");
    }

    private function createClient(string $fullName, int $branchId, int $index): Client
    {
        $parts = preg_split('/\s+/', trim($fullName));
        $firstName = array_shift($parts);
        $lastName = implode(' ', $parts);

        return Client::firstOrCreate(
            ['first_name' => $firstName, 'last_name' => $lastName],
            [
                'branch_id' => $branchId,
                'phone' => '07' . str_pad((string) $index, 8, '0', STR_PAD_LEFT),
                'status' => 'active',
                'region' => 'Pwani',
                'city' => 'Kibaha',
            ]
        );
    }
}
