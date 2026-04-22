<?php

return [
    'base_url' => env('CENTRAL_GATEWAY_URL', 'https://roadya.com'),
    'api_key' => env('CENTRAL_GATEWAY_KEY', ''),
    'api_secret' => env('CENTRAL_GATEWAY_SECRET', ''),
    'timeout' => (int) env('CENTRAL_GATEWAY_TIMEOUT', 30),
];
