<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $locations = [
            ['name' => 'Riga Old Town', 'lat' => 56.9496, 'lon' => 24.1052],
            ['name' => 'Jurmala Beach', 'lat' => 56.9680, 'lon' => 23.7708],
            ['name' => 'Sigulda Castle', 'lat' => 57.1531, 'lon' => 24.8537],
            ['name' => 'Cesis Medieval Castle', 'lat' => 57.3119, 'lon' => 25.2748],
            ['name' => 'Liepaja Seaside', 'lat' => 56.5110, 'lon' => 21.0109],
            ['name' => 'Ventspils Port', 'lat' => 57.3936, 'lon' => 21.5606],
            ['name' => 'Daugavpils Fortress', 'lat' => 55.8750, 'lon' => 26.5360],
            ['name' => 'Gauja National Park', 'lat' => 57.2200, 'lon' => 24.9300],
            ['name' => 'Rundale Palace', 'lat' => 56.4131, 'lon' => 24.0244],
            ['name' => 'Kuldiga Waterfall', 'lat' => 56.9680, 'lon' => 21.9680],
            ['name' => 'Turaida Castle', 'lat' => 57.1850, 'lon' => 24.8470],
            ['name' => 'Jelgava Palace', 'lat' => 56.6520, 'lon' => 23.7130],
            ['name' => 'Aglona Basilica', 'lat' => 56.1330, 'lon' => 27.0000],
            ['name' => 'Cape Kolka', 'lat' => 57.7560, 'lon' => 22.5960],
            ['name' => 'Rezekne Castle Hill', 'lat' => 56.5090, 'lon' => 27.3340],
            ['name' => 'Bauska Castle', 'lat' => 56.4074, 'lon' => 24.1870],
            ['name' => 'Araisi Lake Fortress', 'lat' => 57.2540, 'lon' => 25.2780],
            ['name' => 'Kemeri National Park', 'lat' => 56.9160, 'lon' => 23.4880],
        ];

        foreach ($locations as $i => $loc) {
            Location::create([
                'name' => $loc['name'],
                'lat' => $loc['lat'],
                'lon' => $loc['lon'],
                'image_path' => '/images/locations/' . ($i + 1) . '.jpg',
            ]);
        }
    }
}
