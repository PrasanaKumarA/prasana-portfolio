<?php

declare(strict_types=1);

define('PUBLIC_PATH', __DIR__);

$bootstrapCandidates = [
    __DIR__ . '/_private/includes/bootstrap.php',
    dirname(__DIR__) . '/includes/bootstrap.php',
];

$loaded = false;
foreach ($bootstrapCandidates as $candidate) {
    if (is_file($candidate)) {
        require_once $candidate;
        $loaded = true;
        break;
    }
}

if (!$loaded) {
    http_response_code(500);
    echo 'Application bootstrap file not found.';
    exit(1);
}

$app = new App\Core\Application();
$app->run();
