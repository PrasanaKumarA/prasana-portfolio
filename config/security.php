<?php

declare(strict_types=1);

return [
    'session' => [
        'name' => (string) env('SESSION_NAME', 'PKA_PORTFOLIO_SID'),
        'lifetime' => max(300, (int) env('SESSION_LIFETIME', '3600')),
        'secure' => env_bool('SESSION_SECURE', false),
        'httponly' => env_bool('SESSION_HTTPONLY', true),
        'samesite' => (string) env('SESSION_SAMESITE', 'Lax'),
    ],
    'rate_limits' => [
        'login_max_attempts' => max(1, (int) env('LOGIN_MAX_ATTEMPTS', '5')),
        'login_lockout_seconds' => max(60, (int) env('LOGIN_LOCKOUT_SECONDS', '900')),
        'contact_max_submissions' => max(1, (int) env('CONTACT_MAX_SUBMISSIONS', '5')),
        'contact_window_seconds' => max(60, (int) env('CONTACT_WINDOW_SECONDS', '3600')),
    ],
    'uploads' => [
        'max_image_bytes' => min(10 * 1024 * 1024, max(102400, (int) env('MAX_IMAGE_UPLOAD_BYTES', '5242880'))),
        'max_resume_bytes' => min(10 * 1024 * 1024, max(102400, (int) env('MAX_RESUME_UPLOAD_BYTES', '5242880'))),
        'allowed_image_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
        'allowed_image_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
        'allowed_certificate_extensions' => ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
        'allowed_certificate_mimes' => ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'],
        'allowed_resume_extensions' => ['pdf'],
        'allowed_resume_mimes' => ['application/pdf'],
    ],
];
