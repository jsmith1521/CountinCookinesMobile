<?php

return [
    'paths' => [
        'api/*', 
        'sanctum/csrf-cookie'
    ],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        'http://localhost',
        'https://localhost',
        'capacitor://localhost',
        'https://www.countincookies.com',
        'https://countincookies.com',
        'http://192.168.4.24:8000',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];