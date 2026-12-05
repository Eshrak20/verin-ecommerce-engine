<?php

use App\Services\Delivery\Drivers\SteadfastCourierGateway;
use App\Services\Fraud\Drivers\FraudBdFraudCheckProvider;

return [
    /*
    |--------------------------------------------------------------------------
    | Courier drivers
    |--------------------------------------------------------------------------
    | The database stores the provider code. This map selects its driver.
    */
    'couriers' => [
        'steadfast' => SteadfastCourierGateway::class,

        // Add more drivers as they are implemented:
        // 'pathao' => App\Services\Delivery\Drivers\PathaoCourierGateway::class,
        // 'redx' => App\Services\Delivery\Drivers\RedxCourierGateway::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Fraud-check provider
    |--------------------------------------------------------------------------
    | Leave FRAUD_PROVIDER empty until a real provider is selected.
    */
    'fraud' => [
        'provider' => env('FRAUD_PROVIDER'),

        'drivers' => [
            'fraudbd' => FraudBdFraudCheckProvider::class,
        ],
    ],
];
