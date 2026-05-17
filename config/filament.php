<?php

return [
    'default_filesystem_disk' => env('FILAMENT_FILESYSTEM_DISK', 'public'),
    'assets_path' => null,
    'cache_polymorphic_types' => true,
    'favicon_url' => null,
    'brand_name' => 'RIKAS Digital POS',
    'dark_mode' => true,
    'layout' => 'app',
    'middleware' => [
        'web',
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
    ],
    'auth_middleware' => [
        \Illuminate\Auth\Middleware\Authenticate::class,
    ],
];
