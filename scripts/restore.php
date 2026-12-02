<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';

use App\Core\Database;
use App\Helpers\SqlSplitter;

$options = getopt('', ['file:', 'confirm', 'help']);
if (isset($options['help']) || empty($options['file'])) {
    echo "Usage: php scripts/restore.php --file=storage/backups/backup.sql --confirm\n";
    exit(isset($options['help']) ? 0 : 1);
}

if (!isset($options['confirm'])) {
    fwrite(STDERR, "Safety stop: pass --confirm to execute database restoration.\n");
    exit(1);
}

$file = (string) $options['file'];
if (!str_starts_with($file, '/')) {
    $file = PRIVATE_PATH . '/' . $file;
}

if (!is_file($file) || !is_readable($file)) {
    fwrite(STDERR, "Backup file not found: {$file}\n");
    exit(1);
}

$sql = file_get_contents($file);
if ($sql === false) {
    fwrite(STDERR, "Failed to read backup file.\n");
    exit(1);
}

$pdo = Database::connection();
$statements = SqlSplitter::split($sql);

foreach ($statements as $stmt) {
    $pdo->exec($stmt);
}

echo "Database restored successfully from {$file} (" . count($statements) . " statements executed).\n";
