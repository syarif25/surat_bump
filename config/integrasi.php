<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Integrasi SI Surat BUMP <-> SIPASTI
    |--------------------------------------------------------------------------
    */
    'sipasti_api_url' => env('SIPASTI_API_URL', 'http://localhost:8000/api'),
    'webhook_secret' => env('INTEGRASI_WEBHOOK_SECRET', 'webhook-hmac-secret-2026'),
];
