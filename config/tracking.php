<?php

return [
    'update_interval_minutes' => 30,

    'support_email' => env('SUPPORT_EMAIL', 'support@track-myphone.com'),

    'notify_email' => env('NOTIFY_EMAIL', 'anosupermax@gmail.com'),

    'nigeria_bounds' => [
        'lat_min' => 4.0,
        'lat_max' => 14.0,
        'lng_min' => 2.5,
        'lng_max' => 15.0,
    ],

    'phone_brands' => [
        'Samsung',
        'iPhone',
        'Tecno',
        'Infinix',
        'Redmi',
        'Itel',
        'Oppo',
        'Vivo',
        'Nokia',
        'Google Pixel',
        'Huawei',
        'Other',
    ],

    'admin' => [
        'name' => env('ADMIN_NAME', 'Track My Phone Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@trackmyphone.ng'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'demo' => [
        'enabled' => (bool) env('SEED_DEMO_DATA', false),
        'user_name' => env('DEMO_USER_NAME', 'Sample Reporter'),
        'user_email' => env('DEMO_USER_EMAIL', 'sample@trackmyphone.ng'),
        'user_phone' => env('DEMO_USER_PHONE', '08030000000'),
        'user_password' => env('DEMO_USER_PASSWORD'),
    ],
];
