<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'Prasana Kumar A — Portfolio'),
    'env' => env('APP_ENV', 'production'),
    'debug' => env_bool('APP_DEBUG', false),
    'url' => rtrim((string) env('APP_URL', 'http://localhost:8000'), '/'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Kolkata'),
    'force_https' => env_bool('FORCE_HTTPS', false),
    'admin_setup_token' => (string) env('ADMIN_SETUP_TOKEN', ''),
    'paths' => [
        'private' => PRIVATE_PATH,
        'public' => PUBLIC_PATH,
        'views' => PRIVATE_PATH . '/app/Views',
        'storage' => PRIVATE_PATH . '/storage',
        'logs' => PRIVATE_PATH . '/storage/logs',
        'backups' => PRIVATE_PATH . '/storage/backups',
        'uploads' => PUBLIC_PATH . '/uploads',
    ],
];
