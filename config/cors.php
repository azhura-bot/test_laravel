<?php

return [
    'paths' => [
        'api/*',
        'sso/*',                // ← endpoint SSO (status/issue)
        '.well-known/*',        // ← JWKS
        'sanctum/csrf-cookie',  // kalau pakai Sanctum
    ],

    'allowed_methods' => ['*'],

    // hanya izinkan React dev origin
    'allowed_origins' => ['http://localhost:3000'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // WAJIB true untuk kirim cookie antar-origin
    'supports_credentials' => true,
];
