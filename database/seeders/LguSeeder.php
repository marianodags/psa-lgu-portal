<?php

namespace Database\Seeders;

use App\Models\Lgu;
use App\Models\Province;
use App\Models\Region;
use Illuminate\Database\Seeder;

class LguSeeder extends Seeder
{
    public function run(): void
    {
        // Get Region IX and Zamboanga del Norte
        $region = Region::where('code', 'IX')->first();
        $province = Province::where('code', 'ZAMBOANGA_DEL_NORTE')->first();

        if (!$region || !$province) {
            $this->command->error('Region IX or Zamboanga del Norte not found!');
            return;
        }

        // 27 LGUs of Zamboanga del Norte
        $zamboangaNorteLgus = [
            ['name' => 'Manukan', 'code' => 'MANUKAN', 'type' => 'Municipality', 'sort_order' => 1],
            ['name' => 'Labason', 'code' => 'LABASON', 'type' => 'Municipality', 'sort_order' => 2],
            ['name' => 'Polanco', 'code' => 'POLANCO', 'type' => 'Municipality', 'sort_order' => 3],
            ['name' => 'Siocon', 'code' => 'SIOCON', 'type' => 'Municipality', 'sort_order' => 4],
            ['name' => 'Sirawai', 'code' => 'SIRAWAI', 'type' => 'Municipality', 'sort_order' => 5],
            ['name' => 'Jose Dalman', 'code' => 'JOSE_DALMAN', 'type' => 'Municipality', 'sort_order' => 6],
            ['name' => 'Gutalac', 'code' => 'GUTALAC', 'type' => 'Municipality', 'sort_order' => 7],
            ['name' => 'Tampilisan', 'code' => 'TAMPILISAN', 'type' => 'Municipality', 'sort_order' => 8],
            ['name' => 'Katipunan', 'code' => 'KATIPUNAN', 'type' => 'Municipality', 'sort_order' => 9],
            ['name' => 'Leon B. Postigo', 'code' => 'LEON_B_POSTIGO', 'type' => 'Municipality', 'sort_order' => 10],
            ['name' => 'Mutia', 'code' => 'MUTIA', 'type' => 'Municipality', 'sort_order' => 11],
            ['name' => 'Pres. Manuel A. Roxas', 'code' => 'PRES_MANUEL_A_ROXAS', 'type' => 'Municipality', 'sort_order' => 12],
            ['name' => 'La Libertad', 'code' => 'LA_LIBERTAD', 'type' => 'Municipality', 'sort_order' => 13],
            ['name' => 'Sibutad', 'code' => 'SIBUTAD', 'type' => 'Municipality', 'sort_order' => 14],
            ['name' => 'Sergio Osmeña Sr.', 'code' => 'SERGIO_OSMENA_SR', 'type' => 'Municipality', 'sort_order' => 15],
            ['name' => 'Godod', 'code' => 'GODOD', 'type' => 'Municipality', 'sort_order' => 16],
            ['name' => 'Piñan', 'code' => 'PIÑAN', 'type' => 'Municipality', 'sort_order' => 17],
            ['name' => 'Sindangan', 'code' => 'SINDANGAN', 'type' => 'Municipality', 'sort_order' => 18],
            ['name' => 'Siayan', 'code' => 'SIAYAN', 'type' => 'Municipality', 'sort_order' => 19],
            ['name' => 'Baliguian', 'code' => 'BALIGUIAN', 'type' => 'Municipality', 'sort_order' => 20],
            ['name' => 'Salug', 'code' => 'SALUG', 'type' => 'Municipality', 'sort_order' => 21],
            ['name' => 'Sibuco', 'code' => 'SIBUCO', 'type' => 'Municipality', 'sort_order' => 22],
            ['name' => 'Rizal', 'code' => 'RIZAL_ZN', 'type' => 'Municipality', 'sort_order' => 23],
            ['name' => 'Kalawit', 'code' => 'KALAWIT', 'type' => 'Municipality', 'sort_order' => 24],
            ['name' => 'Liloy', 'code' => 'LILOY', 'type' => 'Municipality', 'sort_order' => 25],
            ['name' => 'Dipolog City', 'code' => 'DIPOLOG_CITY', 'type' => 'City', 'sort_order' => 26],
            ['name' => 'Dapitan City', 'code' => 'DAPITAN_CITY', 'type' => 'City', 'sort_order' => 27],
        ];

        foreach ($zamboangaNorteLgus as $lgu) {
            Lgu::create(array_merge($lgu, [
                'region_id' => $region->id,
                'province_id' => $province->id,
                'submission_instructions' => 'Please submit your requirements through the provided submission portal. Ensure all documents are complete and properly labeled.',
            ]));
        }

        // Also keep some sample LGUs from other regions for demo purposes
        $this->seedSampleLgus();
    }

    private function seedSampleLgus(): void
    {
        // NCR - Cities
        $ncr = Region::where('code', 'NCR')->first();
        $metroManila = Province::where('code', 'METRO_MANILA')->first();

        $ncrCities = [
            ['name' => 'Manila', 'code' => 'MANILA', 'type' => 'City', 'sort_order' => 1],
            ['name' => 'Quezon City', 'code' => 'QUEZON_CITY', 'type' => 'City', 'sort_order' => 2],
            ['name' => 'Caloocan', 'code' => 'CALOOCAN', 'type' => 'City', 'sort_order' => 3],
            ['name' => 'Makati', 'code' => 'MAKATI', 'type' => 'City', 'sort_order' => 4],
            ['name' => 'Taguig', 'code' => 'TAGUIG', 'type' => 'City', 'sort_order' => 5],
        ];

        foreach ($ncrCities as $city) {
            Lgu::create(array_merge($city, [
                'region_id' => $ncr?->id,
                'province_id' => $metroManila?->id,
                'submission_instructions' => 'Please submit your requirements through the provided submission portal. Ensure all documents are complete and properly labeled.',
            ]));
        }
    }
}