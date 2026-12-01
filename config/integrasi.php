<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Integrasi SI Surat BUMP <-> SIPASTI
    |--------------------------------------------------------------------------
    */
    'sipasti_api_url' => env('SIPASTI_API_URL', 'http://127.0.0.1:8000/api'),
    'webhook_secret' => env('INTEGRASI_WEBHOOK_SECRET', 'bump-sipasti-secret-key-2026'),
];
