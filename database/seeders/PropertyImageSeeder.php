<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PropertyImageSeeder extends Seeder
{
    private array $photos = [
        'land' => [
            'photo-1500382017468-9049fed747ef?w=800&h=600&fit=crop',   // green field
            'photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',   // misty valley
            'photo-1500076656116-558758c991c1?w=800&h=600&fit=crop',   // mountain road
            'photo-1472214103451-9374bd1c798e?w=800&h=600&fit=crop',   // scenic landscape
            'photo-1441974231531-c6227db76b6e?w=800&h=600&fit=crop',   // forest path
            'photo-1469474968028-56623f02e42e?w=800&h=600&fit=crop',   // sunrise field
            'photo-1501854140801-50d01698950b?w=800&h=600&fit=crop',   // coastal view
            'photo-1464820453369-31d2c0b651af?w=800&h=600&fit=crop',   // mountain lake
            'photo-1433086966358-54859d0ed716?w=800&h=600&fit=crop',   // waterfall
            'photo-1505144808419-1957a94ca61e?w=800&h=600&fit=crop',   // ocean shore
        ],
        'house' => [
            'photo-1564013799919-ab600027ffc6?w=800&h=600&fit=crop',   // modern white house
            'photo-1600596542815-ffad4c1539a9?w=800&h=600&fit=crop',   // house exterior
            'photo-1600585154340-be6161a56a0c?w=800&h=600&fit=crop',   // luxury living room
            'photo-1600573472550-8090b5e0745e?w=800&h=600&fit=crop',   // modern house front
            'photo-1600047509807-ba8f99d2cdde?w=800&h=600&fit=crop',   // white villa
            'photo-1504674900247-0877df9cc836?w=800&h=600&fit=crop',   // dining room
            'photo-1600585154526-990dced4db0d?w=800&h=600&fit=crop',   // house garden
            'photo-1560448204-e02f11c3d0e2?w=800&h=600&fit=crop',      // cozy living room
            'photo-1600607687939-ce8a6c25118c?w=800&h=600&fit=crop',   // modern kitchen
            'photo-1470337458703-46ad1756a187?w=800&h=600&fit=crop',   // luxury interior
        ],
        'apartment' => [
            'photo-1513584684374-8bab748fbf90?w=800&h=600&fit=crop',   // modern building
            'photo-1512917774080-9991f1c4c750?w=800&h=600&fit=crop',   // apartment exterior
            'photo-1493809842364-78817add7ffb?w=800&h=600&fit=crop',   // modern living room
            'photo-1560185007-cde436f6a4d0?w=800&h=600&fit=crop',      // bright apartment
            'photo-1560185893-a55cbc8c57e8?w=800&h=600&fit=crop',      // apartment interior
            'photo-1522708323590-d24dbb6b0267?w=800&h=600&fit=crop',   // modern room
            'photo-1560448204-e02f11c3d0e2?w=800&h=600&fit=crop',      // interior design
            'photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop',   // modern studio
            'photo-1487958449943-2429e8be8625?w=800&h=600&fit=crop',   // architecture
            'photo-1574362848149-11496d93a7c7?w=800&h=600&fit=crop',   // highrise view
        ],
        'commercial' => [
            'photo-1486406146926-c627a92ad1ab?w=800&h=600&fit=crop',   // office building
            'photo-1497366216548-37526070297c?w=800&h=600&fit=crop',   // modern office
            'photo-1504384308090-c894fdcc538d?w=800&h=600&fit=crop',   // office interior
            'photo-1497366811353-6870744d04b2?w=800&h=600&fit=crop',   // meeting room
            'photo-1497215842964-222b430dc094?w=800&h=600&fit=crop',   // open office
            'photo-1519389950473-47ba0277781c?w=800&h=600&fit=crop',   // workspace laptop
            'photo-1522071820081-009f0129c71c?w=800&h=600&fit=crop',   // team meeting
            'photo-1559136555-9303baea8ebd?w=800&h=600&fit=crop',      // modern building
            'photo-1479839672679-a46483c0e7c8?w=800&h=600&fit=crop',   // store interior
            'photo-1556761175-b413da4baf72?w=800&h=600&fit=crop',      // business meeting
        ],
    ];

    public function run(): void
    {
        Storage::disk('public')->deleteDirectory('properties/featured');
        Storage::disk('public')->deleteDirectory('properties/images');
        PropertyImage::query()->delete();

        $properties = Property::all();
        $total = $properties->count();
        $count = 0;

        foreach ($properties as $property) {
            $count++;
            $cat = $property->category;
            $pool = $this->photos[$cat] ?? $this->photos['land'];
            $shuffled = $pool;
            shuffle($shuffled);

            $featuredPath = 'properties/featured/property_' . $property->id . '.jpg';
            $this->fetchImage('https://images.unsplash.com/' . $shuffled[0], $featuredPath);

            $property->update(['featured_image' => $featuredPath]);

            PropertyImage::create([
                'property_id' => $property->id,
                'path' => $featuredPath,
                'is_primary' => true,
                'caption' => $property->name . ' - Main View',
                'sort_order' => 0,
            ]);

            $galleryCount = rand(2, 3);
            for ($i = 0; $i < $galleryCount; $i++) {
                $galleryPath = 'properties/images/property_' . $property->id . '_gallery_' . $i . '.jpg';
                $this->fetchImage('https://images.unsplash.com/' . $shuffled[$i + 1], $galleryPath);
                PropertyImage::create([
                    'property_id' => $property->id,
                    'path' => $galleryPath,
                    'is_primary' => false,
                    'caption' => $property->name . ' - View ' . ($i + 1),
                    'sort_order' => $i + 1,
                ]);
            }

            $this->command->info("  [$count/$total] {$property->name}");
        }

        $this->command->info('Downloaded real estate images for ' . $properties->count() . ' properties from Unsplash.');
    }

    private function fetchImage(string $url, string $path): void
    {
        try {
            $response = Http::timeout(20)->get($url);
            if ($response->successful()) {
                Storage::disk('public')->put($path, $response->body());
                return;
            }
        } catch (\Exception $e) {
            // fall through to fallback
        }

        $img = imagecreatetruecolor(800, 600);
        $bg = imagecolorallocate($img, 100, 120, 140);
        imagefill($img, 0, 0, $bg);
        $white = imagecolorallocate($img, 255, 255, 255);
        $text = basename($path);
        $tw = imagefontwidth(4) * strlen($text);
        imagestring($img, 4, (800 - $tw) / 2, 290, $text, $white);
        ob_start();
        imagejpeg($img, null, 70);
        $contents = ob_get_clean();
        imagedestroy($img);
        Storage::disk('public')->put($path, $contents);
    }
}
