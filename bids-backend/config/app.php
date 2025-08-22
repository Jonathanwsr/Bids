<?php

return [

    // ... (todas as configurações que você já tinha)

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Jitsi Base URL
    |--------------------------------------------------------------------------
    |
    | Define o domínio base que será usado para gerar links de salas Jitsi.
    | Isso é útil para ambientes locais como http://home-server ou domínios
    | personalizados, e permite flexibilidade ao integrar no frontend.
    |
    */

    'jitsi_base_url' => env('JITSI_BASE_URL', 'http://home-server'),

    'jitsi_host' => env('JITSI_HOST', 'http://localhost'),

];
