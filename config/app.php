<?php
return [
    'name' => env('APP_NAME', 'Souly Hub'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'https://hub.soulyeg.online'),
    'timezone' => env('APP_TIMEZONE', 'Africa/Cairo'),
    'locale' => 'ar',
    'fallback_locale' => 'en',
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
];
