<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\Township;
use Illuminate\Database\Seeder;

class TownshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $region = Region::where('name', 'Yangon')->first();

        if (!$region) {
            return;
        }

        $townships = [
            'Ahlon',
            'Bahan',
            'Botahtaung',
            'Cocokyun',
            'Dagon',
            'Dagon Myothit (East)',
            'Dagon Myothit (North)',
            'Dagon Myothit (Seikkan)',
            'Dagon Myothit (South)',
            'Dala',
            'Dawbon',
            'Hlaing',
            'Hlaingthaya',
            'Hlegu',
            'Hmawbi',
            'Htantabin',
            'Insein',
            'Kamayut',
            'Kawhmu',
            'Khayan',
            'Kungyangon',
            'Kyauktada',
            'Kyauktan',
            'Kyeemyindaing',
            'Lanmadaw',
            'Latha',
            'Mingala Taungnyunt',
            'Mingaladon',
            'North Okkalapa',
            'Pabedan',
            'Pazundaung',
            'Sanchaung',
            'Seikkan',
            'Seikkyi Kanaungto',
            'Shwepyitha',
            'South Okkalapa',
            'Taikkyi',
            'Tamwe',
            'Thanlyin',
            'Thingangyun',
            'Thongwa',
            'Twante',
            'Yankin',
        ];

        Township::where('region_id', $region->id)
            ->whereNotIn('name', $townships)
            ->delete();

        foreach ($townships as $name) {
            Township::updateOrCreate(
                [
                    'region_id' => $region->id,
                    'name' => $name,
                ],
                []
            );
        }
    }
}
