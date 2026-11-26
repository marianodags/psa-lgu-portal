<?php

namespace Database\Seeders;

use App\Models\Province;
use App\Models\Region;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        // NCR - Metro Manila (no provinces, but we'll add a placeholder)
        $ncr = Region::where('code', 'NCR')->first();
        if ($ncr) {
            Province::create([
                'region_id' => $ncr->id,
                'name' => 'Metro Manila',
                'code' => 'METRO_MANILA',
                'sort_order' => 1,
            ]);
        }

        // CAR
        $car = Region::where('code', 'CAR')->first();
        if ($car) {
            $provinces = [
                ['name' => 'Abra', 'code' => 'ABRA', 'sort_order' => 1],
                ['name' => 'Apayao', 'code' => 'APAYAO', 'sort_order' => 2],
                ['name' => 'Benguet', 'code' => 'BENGUET', 'sort_order' => 3],
                ['name' => 'Ifugao', 'code' => 'IFUGAO', 'sort_order' => 4],
                ['name' => 'Kalinga', 'code' => 'KALINGA', 'sort_order' => 5],
                ['name' => 'Mountain Province', 'code' => 'MOUNTAIN_PROVINCE', 'sort_order' => 6],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $car->id]));
            }
        }

        // Region I
        $r1 = Region::where('code', 'I')->first();
        if ($r1) {
            $provinces = [
                ['name' => 'Ilocos Norte', 'code' => 'ILOCOS_NORTE', 'sort_order' => 1],
                ['name' => 'Ilocos Sur', 'code' => 'ILOCOS_SUR', 'sort_order' => 2],
                ['name' => 'La Union', 'code' => 'LA_UNION', 'sort_order' => 3],
                ['name' => 'Pangasinan', 'code' => 'PANGASINAN', 'sort_order' => 4],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r1->id]));
            }
        }

        // Region II
        $r2 = Region::where('code', 'II')->first();
        if ($r2) {
            $provinces = [
                ['name' => 'Batanes', 'code' => 'BATANES', 'sort_order' => 1],
                ['name' => 'Cagayan', 'code' => 'CAGAYAN', 'sort_order' => 2],
                ['name' => 'Isabela', 'code' => 'ISABELA', 'sort_order' => 3],
                ['name' => 'Nueva Vizcaya', 'code' => 'NUEVA_VIZCAYA', 'sort_order' => 4],
                ['name' => 'Quirino', 'code' => 'QUIRINO', 'sort_order' => 5],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r2->id]));
            }
        }

        // Region III
        $r3 = Region::where('code', 'III')->first();
        if ($r3) {
            $provinces = [
                ['name' => 'Aurora', 'code' => 'AURORA', 'sort_order' => 1],
                ['name' => 'Bataan', 'code' => 'BATAAN', 'sort_order' => 2],
                ['name' => 'Bulacan', 'code' => 'BULACAN', 'sort_order' => 3],
                ['name' => 'Nueva Ecija', 'code' => 'NUEVA_ECIJA', 'sort_order' => 4],
                ['name' => 'Pampanga', 'code' => 'PAMPANGA', 'sort_order' => 5],
                ['name' => 'Tarlac', 'code' => 'TARLAC', 'sort_order' => 6],
                ['name' => 'Zambales', 'code' => 'ZAMBALES', 'sort_order' => 7],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r3->id]));
            }
        }

        // Region IV-A
        $r4a = Region::where('code', 'IV-A')->first();
        if ($r4a) {
            $provinces = [
                ['name' => 'Batangas', 'code' => 'BATANGAS', 'sort_order' => 1],
                ['name' => 'Cavite', 'code' => 'CAVITE', 'sort_order' => 2],
                ['name' => 'Laguna', 'code' => 'LAGUNA', 'sort_order' => 3],
                ['name' => 'Quezon', 'code' => 'QUEZON', 'sort_order' => 4],
                ['name' => 'Rizal', 'code' => 'RIZAL', 'sort_order' => 5],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r4a->id]));
            }
        }

        // Region IV-B
        $r4b = Region::where('code', 'IV-B')->first();
        if ($r4b) {
            $provinces = [
                ['name' => 'Marinduque', 'code' => 'MARINDUQUE', 'sort_order' => 1],
                ['name' => 'Occidental Mindoro', 'code' => 'OCCIDENTAL_MINDORO', 'sort_order' => 2],
                ['name' => 'Oriental Mindoro', 'code' => 'ORIENTAL_MINDORO', 'sort_order' => 3],
                ['name' => 'Palawan', 'code' => 'PALAWAN', 'sort_order' => 4],
                ['name' => 'Romblon', 'code' => 'ROMBLON', 'sort_order' => 5],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r4b->id]));
            }
        }

        // Region V
        $r5 = Region::where('code', 'V')->first();
        if ($r5) {
            $provinces = [
                ['name' => 'Albay', 'code' => 'ALBAY', 'sort_order' => 1],
                ['name' => 'Camarines Norte', 'code' => 'CAMARINES_NORTE', 'sort_order' => 2],
                ['name' => 'Camarines Sur', 'code' => 'CAMARINES_SUR', 'sort_order' => 3],
                ['name' => 'Catanduanes', 'code' => 'CATANDUANES', 'sort_order' => 4],
                ['name' => 'Masbate', 'code' => 'MASBATE', 'sort_order' => 5],
                ['name' => 'Sorsogon', 'code' => 'SORSOGON', 'sort_order' => 6],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r5->id]));
            }
        }

        // Region VI
        $r6 = Region::where('code', 'VI')->first();
        if ($r6) {
            $provinces = [
                ['name' => 'Aklan', 'code' => 'AKLAN', 'sort_order' => 1],
                ['name' => 'Antique', 'code' => 'ANTIQUE', 'sort_order' => 2],
                ['name' => 'Capiz', 'code' => 'CAPIZ', 'sort_order' => 3],
                ['name' => 'Guimaras', 'code' => 'GUIMARAS', 'sort_order' => 4],
                ['name' => 'Iloilo', 'code' => 'ILOILO', 'sort_order' => 5],
                ['name' => 'Negros Occidental', 'code' => 'NEGROS_OCCIDENTAL', 'sort_order' => 6],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r6->id]));
            }
        }

        // Region VII
        $r7 = Region::where('code', 'VII')->first();
        if ($r7) {
            $provinces = [
                ['name' => 'Bohol', 'code' => 'BOHOL', 'sort_order' => 1],
                ['name' => 'Cebu', 'code' => 'CEBU', 'sort_order' => 2],
                ['name' => 'Negros Oriental', 'code' => 'NEGROS_ORIENTAL', 'sort_order' => 3],
                ['name' => 'Siquijor', 'code' => 'SIQUIJOR', 'sort_order' => 4],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r7->id]));
            }
        }

        // Region VIII
        $r8 = Region::where('code', 'VIII')->first();
        if ($r8) {
            $provinces = [
                ['name' => 'Biliran', 'code' => 'BILIRAN', 'sort_order' => 1],
                ['name' => 'Eastern Samar', 'code' => 'EASTERN_SAMAR', 'sort_order' => 2],
                ['name' => 'Leyte', 'code' => 'LEYTE', 'sort_order' => 3],
                ['name' => 'Northern Samar', 'code' => 'NORTHERN_SAMAR', 'sort_order' => 4],
                ['name' => 'Samar', 'code' => 'SAMAR', 'sort_order' => 5],
                ['name' => 'Southern Leyte', 'code' => 'SOUTHERN_LEYTE', 'sort_order' => 6],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r8->id]));
            }
        }

        // Region IX
        $r9 = Region::where('code', 'IX')->first();
        if ($r9) {
            $provinces = [
                ['name' => 'Zamboanga del Norte', 'code' => 'ZAMBOANGA_DEL_NORTE', 'sort_order' => 1],
                ['name' => 'Zamboanga del Sur', 'code' => 'ZAMBOANGA_DEL_SUR', 'sort_order' => 2],
                ['name' => 'Zamboanga Sibugay', 'code' => 'ZAMBOANGA_SIBUGAY', 'sort_order' => 3],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r9->id]));
            }
        }

        // Region X
        $r10 = Region::where('code', 'X')->first();
        if ($r10) {
            $provinces = [
                ['name' => 'Bukidnon', 'code' => 'BUKIDNON', 'sort_order' => 1],
                ['name' => 'Camiguin', 'code' => 'CAMIGUIN', 'sort_order' => 2],
                ['name' => 'Lanao del Norte', 'code' => 'LANAO_DEL_NORTE', 'sort_order' => 3],
                ['name' => 'Misamis Occidental', 'code' => 'MISAMIS_OCCIDENTAL', 'sort_order' => 4],
                ['name' => 'Misamis Oriental', 'code' => 'MISAMIS_ORIENTAL', 'sort_order' => 5],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r10->id]));
            }
        }

        // Region XI
        $r11 = Region::where('code', 'XI')->first();
        if ($r11) {
            $provinces = [
                ['name' => 'Davao de Oro', 'code' => 'DAVAO_DE_ORO', 'sort_order' => 1],
                ['name' => 'Davao del Norte', 'code' => 'DAVAO_DEL_NORTE', 'sort_order' => 2],
                ['name' => 'Davao del Sur', 'code' => 'DAVAO_DEL_SUR', 'sort_order' => 3],
                ['name' => 'Davao Occidental', 'code' => 'DAVAO_OCCIDENTAL', 'sort_order' => 4],
                ['name' => 'Davao Oriental', 'code' => 'DAVAO_ORIENTAL', 'sort_order' => 5],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r11->id]));
            }
        }

        // Region XII
        $r12 = Region::where('code', 'XII')->first();
        if ($r12) {
            $provinces = [
                ['name' => 'Cotabato', 'code' => 'COTABATO', 'sort_order' => 1],
                ['name' => 'Sarangani', 'code' => 'SARANGANI', 'sort_order' => 2],
                ['name' => 'South Cotabato', 'code' => 'SOUTH_COTABATO', 'sort_order' => 3],
                ['name' => 'Sultan Kudarat', 'code' => 'SULTAN_KUDARAT', 'sort_order' => 4],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r12->id]));
            }
        }

        // Region XIII
        $r13 = Region::where('code', 'XIII')->first();
        if ($r13) {
            $provinces = [
                ['name' => 'Agusan del Norte', 'code' => 'AGUSAN_DEL_NORTE', 'sort_order' => 1],
                ['name' => 'Agusan del Sur', 'code' => 'AGUSAN_DEL_SUR', 'sort_order' => 2],
                ['name' => 'Dinagat Islands', 'code' => 'DINAGAT_ISLANDS', 'sort_order' => 3],
                ['name' => 'Surigao del Norte', 'code' => 'SURIGAO_DEL_NORTE', 'sort_order' => 4],
                ['name' => 'Surigao del Sur', 'code' => 'SURIGAO_DEL_SUR', 'sort_order' => 5],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $r13->id]));
            }
        }

        // BARMM
        $barmm = Region::where('code', 'BARMM')->first();
        if ($barmm) {
            $provinces = [
                ['name' => 'Basilan', 'code' => 'BASILAN', 'sort_order' => 1],
                ['name' => 'Lanao del Sur', 'code' => 'LANAO_DEL_SUR', 'sort_order' => 2],
                ['name' => 'Maguindanao del Norte', 'code' => 'MAGUINDANAO_DEL_NORTE', 'sort_order' => 3],
                ['name' => 'Maguindanao del Sur', 'code' => 'MAGUINDANAO_DEL_SUR', 'sort_order' => 4],
                ['name' => 'Sulu', 'code' => 'SULU', 'sort_order' => 5],
                ['name' => 'Tawi-Tawi', 'code' => 'TAWI_TAWI', 'sort_order' => 6],
            ];
            foreach ($provinces as $p) {
                Province::create(array_merge($p, ['region_id' => $barmm->id]));
            }
        }
    }
}