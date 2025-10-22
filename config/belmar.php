<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Belmar CRM API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Belmar CRM API integration
    |
    */

    'api_url' => env('BELMAR_API_URL', 'https://crm.belmar.pro/api/v1'),

    'token' => env('BELMAR_TOKEN', 'ba67df6a-a17c-476f-8e95-bcdb75ed3958'),

    'defaults' => [
        'box_id' => 28,
        'offer_id' => 5,
        'country_code' => 'GB',
        'language' => 'en',
        'password' => 'qwerty12',
    ],

    'limits' => [
        'max_lead_limit' => 500,
        'default_lead_limit' => 100,
        'max_date_range_days' => 60,
        'default_date_range_days' => 30,
    ],
];
