<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Township;
use App\Models\DeliveryZone;

class RajaOngkirController extends Controller
{
    public function province()
    {
        $region = Region::where('name', 'Yangon')->first();
        $provinces = collect();

        if ($region) {
            $provinces->push([
                'province_id' => $region->id,
                'province' => $region->name,
            ]);
        }

        return response()->json($provinces);
    }

    public function city($province_id)
    {
        if (empty($province_id) || !is_numeric($province_id)) {
            abort(404);
        }

        $yangonId = Region::where('name', 'Yangon')->value('id');
        if (!$yangonId || (int)$province_id !== (int)$yangonId) {
            return response()->json([]);
        }

        $cities = Township::with('deliveryZone')
            ->where('region_id', $province_id)
            ->whereHas('deliveryZone', function ($query) {
                $query->where('source', 'osrm_nominatim');
            })
            ->orderBy('name')
            ->get()
            ->map(function ($township) {
                return [
                    'city_id' => $township->id,
                    'type' => 'Township',
                    'city_name' => $township->name,
                    'zone' => $township->deliveryZone->zone ?? null,
                ];
            })
            ->values();

        return response()->json($cities);
    }


    public function cost($origin, $destination, $quantity, $courier)
    {
        if (!is_numeric($destination) || !is_numeric($quantity)) {
            abort(404);
        }

        $yangonId = Region::where('name', 'Yangon')->value('id');
        if (!$yangonId) {
            return response()->json([
                'shipping_cost' => 0,
            ]);
        }

        $destinationId = (int)$destination;
        $qty = (int)$quantity;

        if ($qty <= 0) {
            return response()->json([
                'shipping_cost' => 0,
            ]);
        }

        $zone = DeliveryZone::where('township_id', $destinationId)
            ->where('source', 'osrm_nominatim')
            ->whereHas('township', function ($query) use ($yangonId) {
                $query->where('region_id', $yangonId);
            })
            ->first();

        if ($zone) {
            $shippingCost = $zone->base_fee + ($zone->fee_per_item * $qty);

            return response()->json([
                'shipping_cost' => $shippingCost,
                'destination_township_id' => $destinationId,
                'quantity' => $qty,
                'currency' => 'MMK',
                'zone' => $zone->zone,
                'distance_km' => $zone->distance_km,
                'duration_min' => $zone->duration_min,
                'rules' => [
                    'base_fee' => $zone->base_fee,
                    'fee_per_item' => $zone->fee_per_item,
                    'source' => $zone->source,
                ],
            ]);
        }

        return response()->json([
            'shipping_cost' => 0,
            'destination_township_id' => $destinationId,
            'quantity' => $qty,
            'currency' => 'MMK',
            'zone' => null,
            'distance_km' => null,
            'duration_min' => null,
            'message' => 'Shipping is unavailable for this township right now.',
            'rules' => [
                'base_fee' => 0,
                'fee_per_item' => 0,
                'source' => 'unavailable',
            ],
        ], 422);
    }
}
