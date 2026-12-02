<?php

declare(strict_types=1);

if (!defined('PUBLIC_PATH')) {
    $detectedPublic = is_dir(dirname(__DIR__) . '/public')
        ? dirname(__DIR__) . '/public'
        : dirname(__DIR__);
    define('PUBLIC_PATH', $detectedPublic);
}

if (!defined('PRIVATE_PATH')) {
    if (is_dir(PUBLIC_PATH . '/_private/app')) {
        define('PRIVATE_PATH', PUBLIC_PATH . '/_private');
    } else {
        define('PRIVATE_PATH', dirname(__DIR__));
    }
}

$autoloadPath = PRIVATE_PATH . '/vendor/autoload.php';
if (!is_file($autoloadPath)) {
    http_response_code(500);
    echo 'Application dependencies are missing. Run composer install.';
    exit(1);
}

require_once $autoloadPath;

use App\Core\Env;

$envFile = PRIVATE_PATH . '/.env';
if (is_file($envFile)) {
    Env::load($envFile);
}

$timezone = env('APP_TIMEZONE', 'Asia/Kolkata');
if (is_string($timezone) && $timezone !== '') {
    @date_default_timezone_set($timezone);
}
