<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\Township;
use App\Models\ShippingRate;
use App\Models\DeliveryZone;
use Illuminate\Database\Seeder;

class DeliveryZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $yangonId = Region::where('name', 'Yangon')->value('id');
        if (!$yangonId) {
            return;
        }

        $zoneRules = config('delivery.zones');

        $townships = Township::where('region_id', $yangonId)->get();
        foreach ($townships as $township) {
            $rate = ShippingRate::where('township_id', $township->id)->first();

            $baseFee = $rate?->base_fee ?? $zoneRules['B']['base_fee'];
            $feePerItem = $rate?->fee_per_item ?? $zoneRules['B']['fee_per_item'];
            $zone = $this->inferZoneByFee($baseFee, $feePerItem, $zoneRules);

            DeliveryZone::updateOrCreate(
                ['township_id' => $township->id],
                [
                    'zone' => $zone,
                    'base_fee' => $baseFee,
                    'fee_per_item' => $feePerItem,
                    'source' => 'seed_from_existing_rate',
                    'calculated_at' => now(),
                ]
            );
        }
    }

    private function inferZoneByFee(int $baseFee, int $feePerItem, array $zoneRules): string
    {
        if (
            $baseFee <= (int) $zoneRules['A']['base_fee'] &&
            $feePerItem <= (int) $zoneRules['A']['fee_per_item']
        ) {
            return 'A';
        }

        if (
            $baseFee <= (int) $zoneRules['B']['base_fee'] &&
            $feePerItem <= (int) $zoneRules['B']['fee_per_item']
        ) {
            return 'B';
        }

        return 'C';
    }
}

