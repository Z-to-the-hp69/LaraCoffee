<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\Township;
use App\Models\ShippingRate;
use Illuminate\Database\Seeder;

class ShippingRateSeeder extends Seeder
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

        $centralTownships = [
            'Ahlon',
            'Bahan',
            'Botahtaung',
            'Dagon',
            'Kamayut',
            'Kyauktada',
            'Kyeemyindaing',
            'Lanmadaw',
            'Latha',
            'Mingala Taungnyunt',
            'Pabedan',
            'Pazundaung',
            'Sanchaung',
            'Seikkan',
            'Tamwe',
            'Yankin',
        ];

        $townships = Township::where('region_id', $region->id)->get();

        foreach ($townships as $township) {
            $isCentral = in_array($township->name, $centralTownships, true);
            $rate = $isCentral
                ? ['base_fee' => 2000, 'fee_per_item' => 250]
                : ['base_fee' => 3000, 'fee_per_item' => 350];

            ShippingRate::updateOrCreate(
                ['township_id' => $township->id],
                [
                    'base_fee' => $rate['base_fee'],
                    'fee_per_item' => $rate['fee_per_item'],
                ]
            );
        }
    }
}
