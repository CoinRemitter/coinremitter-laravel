<?php

return [

    'coins' => [
        'BTC' => [
            'api_key' => env('COINREMITTER_BTC_API_KEY'),
            'password' => env('COINREMITTER_BTC_PASSWORD'),
        ],
        'LTC' => [
            'api_key' => env('COINREMITTER_LTC_API_KEY'),
            'password' => env('COINREMITTER_LTC_PASSWORD'),
        ],
        'ETH' => [
            'api_key' => env('COINREMITTER_ETH_API_KEY'),
            'password' => env('COINREMITTER_ETH_PASSWORD'),
        ],
    ],
];
