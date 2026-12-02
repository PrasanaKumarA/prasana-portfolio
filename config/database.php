<?php

declare(strict_types=1);

$isTest = defined('APP_TESTING') && APP_TESTING === true;

return [
    'driver' => 'mysql',
    'host' => $isTest
        ? (string) env('TEST_DB_HOST', env('DB_HOST', '127.0.0.1'))
        : (string) env('DB_HOST', '127.0.0.1'),
    'port' => (int) ($isTest
        ? env('TEST_DB_PORT', env('DB_PORT', '3306'))
        : env('DB_PORT', '3306')),
    'database' => $isTest
        ? (string) env('TEST_DB_DATABASE', 'prasana_portfolio_test')
        : (string) env('DB_DATABASE', 'prasana_portfolio'),
    'username' => $isTest
        ? (string) env('TEST_DB_USERNAME', env('DB_USERNAME', 'root'))
        : (string) env('DB_USERNAME', 'root'),
    'password' => $isTest
        ? (string) env('TEST_DB_PASSWORD', env('DB_PASSWORD', ''))
        : (string) env('DB_PASSWORD', ''),
    'charset' => (string) env('DB_CHARSET', 'utf8mb4'),
    'collation' => 'utf8mb4_unicode_ci',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
];
