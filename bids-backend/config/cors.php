<?php

return [

    'paths' => ['api/*', 'login', 'logout', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Use apenas UMA linha para allowed_origins
    'allowed_origins' => ['*'], // ou especifique: ['http://192.168.1.8:19000']

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

   
    'supports_credentials' => false,
];
