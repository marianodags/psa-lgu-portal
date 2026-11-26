<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            ['name' => 'National Capital Region (NCR)', 'code' => 'NCR', 'sort_order' => 1],
            ['name' => 'Cordillera Administrative Region (CAR)', 'code' => 'CAR', 'sort_order' => 2],
            ['name' => 'Region I (Ilocos Region)', 'code' => 'I', 'sort_order' => 3],
            ['name' => 'Region II (Cagayan Valley)', 'code' => 'II', 'sort_order' => 4],
            ['name' => 'Region III (Central Luzon)', 'code' => 'III', 'sort_order' => 5],
            ['name' => 'Region IV-A (CALABARZON)', 'code' => 'IV-A', 'sort_order' => 6],
            ['name' => 'Region IV-B (MIMAROPA)', 'code' => 'IV-B', 'sort_order' => 7],
            ['name' => 'Region V (Bicol Region)', 'code' => 'V', 'sort_order' => 8],
            ['name' => 'Region VI (Western Visayas)', 'code' => 'VI', 'sort_order' => 9],
            ['name' => 'Region VII (Central Visayas)', 'code' => 'VII', 'sort_order' => 10],
            ['name' => 'Region VIII (Eastern Visayas)', 'code' => 'VIII', 'sort_order' => 11],
            ['name' => 'Region IX (Zamboanga Peninsula)', 'code' => 'IX', 'sort_order' => 12],
            ['name' => 'Region X (Northern Mindanao)', 'code' => 'X', 'sort_order' => 13],
            ['name' => 'Region XI (Davao Region)', 'code' => 'XI', 'sort_order' => 14],
            ['name' => 'Region XII (SOCCSKSARGEN)', 'code' => 'XII', 'sort_order' => 15],
            ['name' => 'Region XIII (Caraga)', 'code' => 'XIII', 'sort_order' => 16],
            ['name' => 'Bangsamoro Autonomous Region in Muslim Mindanao (BARMM)', 'code' => 'BARMM', 'sort_order' => 17],
        ];

        foreach ($regions as $region) {
            Region::create($region);
        }
    }
}