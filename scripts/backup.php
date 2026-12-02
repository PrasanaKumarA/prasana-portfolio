<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';

use App\Core\Config;
use App\Core\Database;

$options = getopt('', ['output:', 'help']);
if (isset($options['help'])) {
    echo "Usage: php scripts/backup.php [--output=/path/to/backup.sql]\n";
    exit(0);
}

$backupDir = (string) Config::get('app.paths.backups', PRIVATE_PATH . '/storage/backups');
if (!is_dir($backupDir) && !@mkdir($backupDir, 0750, true) && !is_dir($backupDir)) {
    fwrite(STDERR, "Unable to create backup directory: {$backupDir}\n");
    exit(1);
}

$dbName = (string) Config::get('database.database', 'portfolio');
$timestamp = date('Ymd_His');
$outFile = (string) ($options['output'] ?? ($backupDir . "/{$dbName}_{$timestamp}.sql"));

$pdo = Database::connection();
$tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) ?: [];

$fh = fopen($outFile, 'wb');
if ($fh === false) {
    fwrite(STDERR, "Unable to write backup file: {$outFile}\n");
    exit(1);
}

fwrite($fh, "-- Prasana Kumar A Portfolio CMS SQL Backup\n");
fwrite($fh, "-- Database: {$dbName}\n");
fwrite($fh, "-- Generated: " . date('c') . "\n\n");
fwrite($fh, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n");

foreach ($tables as $table) {
    $safeTable = str_replace('`', '``', (string) $table);
    $createRow = $pdo->query("SHOW CREATE TABLE `{$safeTable}`")->fetch(PDO::FETCH_ASSOC);
    $createSql = (string) ($createRow['Create Table'] ?? '');
    fwrite($fh, "DROP TABLE IF EXISTS `{$safeTable}`;\n");
    fwrite($fh, $createSql . ";\n\n");

    $rows = $pdo->query("SELECT * FROM `{$safeTable}`")->fetchAll(PDO::FETCH_ASSOC) ?: [];
    if ($rows !== []) {
        $cols = array_map(static fn (string $c): string => '`' . str_replace('`', '``', $c) . '`', array_keys($rows[0]));
        $colList = implode(', ', $cols);

        foreach ($rows as $row) {
            $vals = [];
            foreach ($row as $val) {
                if ($val === null) {
                    $vals[] = 'NULL';
                } else {
                    $vals[] = $pdo->quote((string) $val);
                }
            }
            fwrite($fh, "INSERT INTO `{$safeTable}` ({$colList}) VALUES (" . implode(', ', $vals) . ");\n");
        }
        fwrite($fh, "\n");
    }
}

fwrite($fh, "SET FOREIGN_KEY_CHECKS = 1;\n");
fclose($fh);
@chmod($outFile, 0600);

echo "Backup written successfully: {$outFile} (" . filesize($outFile) . " bytes)\n";
