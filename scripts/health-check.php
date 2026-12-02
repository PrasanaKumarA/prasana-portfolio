<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';

use App\Core\Config;
use App\Core\Database;

$options = getopt('', ['http:', 'help']);
if (isset($options['help'])) {
    echo "Usage: php scripts/health-check.php [--http=http://127.0.0.1:8000]\n";
    exit(0);
}

$failures = [];
$warnings = [];

echo "=== Portfolio CMS Health Check ===\n";

// 1. PHP Version & Extensions
echo 'PHP Version: ' . PHP_VERSION . "\n";
if (version_compare(PHP_VERSION, '8.2.0', '<')) {
    $failures[] = 'PHP 8.2+ is required.';
}

foreach (['pdo', 'pdo_mysql', 'fileinfo', 'mbstring', 'gd', 'json'] as $ext) {
    if (!extension_loaded($ext)) {
        $failures[] = "Missing PHP extension: {$ext}";
    }
}

// 2. Database & Required Tables
$requiredTables = [
    'admins', 'profiles', 'skills', 'skill_categories', 'experiences',
    'projects', 'project_categories', 'project_images', 'education',
    'certifications', 'social_links', 'messages', 'site_settings', 'audit_logs',
];

try {
    $pdo = Database::connection();
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) ?: [];
    $missing = array_diff($requiredTables, $tables);
    if ($missing !== []) {
        $failures[] = 'Missing database tables: ' . implode(', ', $missing);
    } else {
        echo "Database tables: OK (" . count($tables) . " tables present)\n";
    }
} catch (Throwable $e) {
    $failures[] = 'Database check failed: ' . $e->getMessage();
}

// 3. Directory Writability
foreach ([
    Config::get('app.paths.logs'),
    Config::get('app.paths.backups'),
    Config::get('app.paths.uploads') . '/profile',
    Config::get('app.paths.uploads') . '/projects',
    Config::get('app.paths.uploads') . '/certificates',
    Config::get('app.paths.uploads') . '/resumes',
] as $dir) {
    if (!is_dir((string) $dir) || !is_writable((string) $dir)) {
        $failures[] = "Directory not writable: {$dir}";
    }
}

// 4. Environment Posture
if (config('app.env') === 'production' && config('app.debug') === true) {
    $failures[] = 'APP_DEBUG must be false in production.';
}

// 5. Optional Live HTTP Check
if (!empty($options['http'])) {
    $base = rtrim((string) $options['http'], '/');
    $checks = [
        '/' => [200],
        '/admin/login' => [200],
        '/robots.txt' => [200],
        '/sitemap.xml' => [200],
        '/.env' => [403, 404],
        '/_private/.env' => [403, 404],
        '/config/database.php' => [403, 404],
    ];

    foreach ($checks as $path => $expectedCodes) {
        $ctx = stream_context_create(['http' => ['ignore_errors' => true, 'timeout' => 5, 'follow_location' => 0]]);
        @file_get_contents($base . $path, false, $ctx);
        $statusLine = $http_response_header[0] ?? 'HTTP/1.1 000';
        preg_match('/\s(\d{3})\s/', $statusLine, $m);
        $code = (int) ($m[1] ?? 0);
        if (!in_array($code, $expectedCodes, true)) {
            $failures[] = "HTTP check failed for {$path}: got {$code}, expected " . implode('/', $expectedCodes);
        } else {
            echo "HTTP {$path}: {$code} (OK)\n";
        }
    }
}

foreach ($warnings as $w) {
    echo "WARNING: {$w}\n";
}

if ($failures !== []) {
    foreach ($failures as $f) {
        fwrite(STDERR, "FAILURE: {$f}\n");
    }
    exit(1);
}

echo "Health check PASSED.\n";
