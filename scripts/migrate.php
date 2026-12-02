<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';

use App\Core\Database;
use App\Helpers\SqlSplitter;

$pdo = Database::connection();
$pdo->exec(
    'CREATE TABLE IF NOT EXISTS schema_migrations (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        migration VARCHAR(191) NOT NULL,
        applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_schema_migrations_name (migration)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$applied = $pdo->query('SELECT migration FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN) ?: [];
$appliedSet = array_flip($applied);

$files = glob(PRIVATE_PATH . '/database/migrations/*.sql') ?: [];
sort($files);

$ran = 0;
foreach ($files as $file) {
    $name = basename($file);
    if (isset($appliedSet[$name])) {
        echo "Skipping {$name} (already applied)\n";
        continue;
    }

    echo "Applying {$name}...\n";
    $sql = file_get_contents($file);
    if ($sql === false) {
        fwrite(STDERR, "Failed to read migration: {$name}\n");
        exit(1);
    }

    foreach (SqlSplitter::split($sql) as $stmt) {
        $pdo->exec($stmt);
    }

    $ins = $pdo->prepare('INSERT IGNORE INTO schema_migrations (migration) VALUES (:m)');
    $ins->execute(['m' => $name]);
    $ran++;
}

echo "Migrations complete. Applied {$ran} new migration(s).\n";
