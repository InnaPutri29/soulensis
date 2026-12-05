<?php

return [
    // Admin account + panel. The seeder only sets the password when the account is new or ADMIN_PASSWORD is set,
    // so a password changed later is never reset back by re-seeding.
    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@soulensis.id'),
        'password' => env('ADMIN_PASSWORD'),
        'path' => env('ADMIN_PATH', 'admin'),
        // Where "new paid order" emails go (defaults to the admin login email).
        'notify_email' => env('ADMIN_NOTIFY_EMAIL'),
    ],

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
