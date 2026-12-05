<?php

return [
    'payment' => [
        'driver' => env('PAYMENT_DRIVER', 'mock'),
        'midtrans' => [
            'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
            'server_key' => env('MIDTRANS_SERVER_KEY', ''),
            'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
        ],
    ],

    'shipping' => [
        'driver' => env('SHIPPING_DRIVER', 'mock'),
        'default_weight_grams' => 100,
        'biteship' => [
            'api_key' => env('BITESHIP_API_KEY', ''),
            'origin_postal_code' => env('BITESHIP_ORIGIN_POSTAL_CODE', '12190'),
            'couriers' => env('BITESHIP_COURIERS', 'jne,jnt,sicepat'),
        ],
    ],
];
