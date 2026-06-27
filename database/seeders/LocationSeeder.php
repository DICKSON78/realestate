<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('districts')->truncate();
        DB::table('regions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $regions = [
            // Tanzania Mainland
            ['name' => 'Dar es Salaam', 'type' => 'mainland', 'districts' => ['Ilala', 'Kigamboni', 'Kinondoni', 'Temeke', 'Ubungo']],
            ['name' => 'Arusha', 'type' => 'mainland', 'districts' => ['Arusha City', 'Arusha Rural', 'Karatu', 'Longido', 'Monduli', 'Ngorongoro']],
            ['name' => 'Mwanza', 'type' => 'mainland', 'districts' => ['Ilemela', 'Kwimba', 'Magu', 'Misungwi', 'Nyamagana', 'Sengerema', 'Ukerewe', 'Buchosa']],
            ['name' => 'Dodoma', 'type' => 'mainland', 'districts' => ['Bahi', 'Chamwino', 'Chemba', 'Dodoma City', 'Kondoa', 'Kongwa', 'Mpwapwa']],
            ['name' => 'Mbeya', 'type' => 'mainland', 'districts' => ['Busokelo', 'Chunya', 'Kyela', 'Mbarali', 'Mbeya City', 'Mbeya Rural', 'Rungwe']],
            ['name' => 'Morogoro', 'type' => 'mainland', 'districts' => ['Gairo', 'Kilombero', 'Kilosa', 'Morogoro City', 'Morogoro Rural', 'Mvomero', 'Ulanga', 'Ifakara Town']],
            ['name' => 'Tanga', 'type' => 'mainland', 'districts' => ['Handeni', 'Handeni Town', 'Kilindi', 'Korogwe', 'Korogwe Town', 'Lushoto', 'Muheza', 'Mkinga', 'Pangani', 'Tanga City']],
            ['name' => 'Kilimanjaro', 'type' => 'mainland', 'districts' => ['Hai', 'Moshi City', 'Moshi Rural', 'Mwanga', 'Rombo', 'Same', 'Siha']],
            ['name' => 'Tabora', 'type' => 'mainland', 'districts' => ['Igunga', 'Kaliua', 'Nzega', 'Sikonge', 'Tabora City', 'Tabora Rural', 'Urambo', 'Uyui']],
            ['name' => 'Kigoma', 'type' => 'mainland', 'districts' => ['Buhigwe', 'Kakonko', 'Kasulu', 'Kasulu Town', 'Kibondo', 'Kigoma', 'Kigoma Town', 'Uvinza']],
            ['name' => 'Iringa', 'type' => 'mainland', 'districts' => ['Iringa City', 'Iringa Rural', 'Kilolo', 'Mafinga Town', 'Mufindi']],
            ['name' => 'Ruvuma', 'type' => 'mainland', 'districts' => ['Mbinga', 'Mbinga Town', 'Namtumbo', 'Nyasa', 'Songea City', 'Songea Rural', 'Tunduru']],
            ['name' => 'Shinyanga', 'type' => 'mainland', 'districts' => ['Kahama Town', 'Kishapu', 'Msalala', 'Shinyanga City', 'Shinyanga Rural', 'Ushetu']],
            ['name' => 'Singida', 'type' => 'mainland', 'districts' => ['Ikungi', 'Iramba', 'Manyoni', 'Mkalama', 'Singida City', 'Singida Rural']],
            ['name' => 'Manyara', 'type' => 'mainland', 'districts' => ['Babati', 'Babati Town', 'Hanang\'', 'Kiteto', 'Mbulu', 'Mbulu Town', 'Simanjiro']],
            ['name' => 'Kagera', 'type' => 'mainland', 'districts' => ['Biharamulo', 'Bukoba', 'Bukoba Town', 'Karagwe', 'Kyerwa', 'Missenyi', 'Muleba', 'Ngara']],
            ['name' => 'Rukwa', 'type' => 'mainland', 'districts' => ['Kalambo', 'Nkasi', 'Sumbawanga City', 'Sumbawanga Rural']],
            ['name' => 'Katavi', 'type' => 'mainland', 'districts' => ['Mlele', 'Mpanda', 'Mpanda Town', 'Mpimbwe', 'Tanganyika']],
            ['name' => 'Songwe', 'type' => 'mainland', 'districts' => ['Ileje', 'Mbozi', 'Momba', 'Songwe', 'Tunduma Town']],
            ['name' => 'Njombe', 'type' => 'mainland', 'districts' => ['Ludewa', 'Makambako Town', 'Makete', 'Njombe', 'Njombe Town', 'Wanging\'ombe']],
            ['name' => 'Mtwara', 'type' => 'mainland', 'districts' => ['Masasi', 'Masasi Town', 'Mtwara City', 'Mtwara Rural', 'Nanyamba Town', 'Nanyumbu', 'Newala', 'Newala Town', 'Tandahimba']],
            ['name' => 'Lindi', 'type' => 'mainland', 'districts' => ['Kilwa', 'Lindi City', 'Lindi Rural', 'Liwale', 'Nachingwea', 'Ruangwa']],
            ['name' => 'Coast (Pwani)', 'type' => 'mainland', 'districts' => ['Bagamoyo', 'Chalinze', 'Kibaha', 'Kibaha Town', 'Kisarawe', 'Mafia', 'Mkuranga', 'Rufiji', 'Rufiji Town']],
            ['name' => 'Mara', 'type' => 'mainland', 'districts' => ['Bunda', 'Bunda Town', 'Butiama', 'Musoma City', 'Musoma Rural', 'Rorya', 'Serengeti', 'Tarime', 'Tarime Town']],
            ['name' => 'Simiyu', 'type' => 'mainland', 'districts' => ['Bariadi', 'Bariadi Town', 'Busega', 'Itilima', 'Maswa', 'Meatu']],
            ['name' => 'Geita', 'type' => 'mainland', 'districts' => ['Bukombe', 'Chato', 'Geita', 'Geita Town', 'Mbogwe', 'Nyang\'hwale']],

            // Zanzibar
            ['name' => 'Zanzibar Urban/West (Mjini Magharibi)', 'type' => 'zanzibar', 'districts' => ['Magharibi A', 'Magharibi B', 'Mjini']],
            ['name' => 'Zanzibar North (Kaskazini Unguja)', 'type' => 'zanzibar', 'districts' => ['Kaskazini A', 'Kaskazini B']],
            ['name' => 'Zanzibar South (Kusini Unguja)', 'type' => 'zanzibar', 'districts' => ['Kati', 'Kusini']],
            ['name' => 'Pemba North (Kaskazini Pemba)', 'type' => 'zanzibar', 'districts' => ['Micheweni', 'Wete']],
            ['name' => 'Pemba South (Kusini Pemba)', 'type' => 'zanzibar', 'districts' => ['Chake Chake', 'Mkoani']],
        ];

        foreach ($regions as $region) {
            $districts = $region['districts'];
            unset($region['districts']);
            $regionId = DB::table('regions')->insertGetId($region);
            foreach ($districts as $district) {
                DB::table('districts')->insert(['region_id' => $regionId, 'name' => $district]);
            }
        }
    }
}
