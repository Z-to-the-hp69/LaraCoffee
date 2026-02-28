<?php

return [
    'hub' => [
        'name' => env('DELIVERY_HUB_NAME', 'Parami Road, Hlaing, Yangon'),
        'lat' => (float) env('DELIVERY_HUB_LAT', 16.8259),
        'lng' => (float) env('DELIVERY_HUB_LNG', 96.1348),
    ],

    // Distance thresholds (in km) for assigning zones.
    'thresholds' => [
        'zone_a_max_km' => (float) env('DELIVERY_ZONE_A_MAX_KM', 6),
        'zone_b_max_km' => (float) env('DELIVERY_ZONE_B_MAX_KM', 12),
    ],

    'zones' => [
        'A' => [
            'base_fee' => (int) env('DELIVERY_ZONE_A_BASE_FEE', 2000),
            'fee_per_item' => (int) env('DELIVERY_ZONE_A_FEE_PER_ITEM', 250),
        ],
        'B' => [
            'base_fee' => (int) env('DELIVERY_ZONE_B_BASE_FEE', 3000),
            'fee_per_item' => (int) env('DELIVERY_ZONE_B_FEE_PER_ITEM', 350),
        ],
        'C' => [
            'base_fee' => (int) env('DELIVERY_ZONE_C_BASE_FEE', 4000),
            'fee_per_item' => (int) env('DELIVERY_ZONE_C_FEE_PER_ITEM', 450),
        ],
    ],

    'providers' => [
        'nominatim_url' => env('DELIVERY_NOMINATIM_URL', 'https://nominatim.openstreetmap.org/search'),
        'osrm_url' => env('DELIVERY_OSRM_URL', 'https://router.project-osrm.org'),
        'user_agent' => env('DELIVERY_USER_AGENT', 'LaracoffeeDeliveryZones/1.0'),
        'throttle_usleep' => (int) env('DELIVERY_THROTTLE_USLEEP', 1100000),
    ],
];

