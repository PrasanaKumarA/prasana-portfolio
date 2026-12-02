<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

$root = dirname(__DIR__);
$dist = $root . '/dist';
$strict = in_array('--strict', $argv ?? [], true);

if ($strict && is_dir($root . '/vendor/phpunit')) {
    fwrite(STDERR, "BUILD ERROR: Dev dependencies (vendor/phpunit) detected in --strict mode. Run 'composer install --no-dev --optimize-autoloader' first.\n");
    exit(1);
}

function removeDirRecursive(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        if ($item->isDir()) {
            rmdir($item->getPathname());
        } else {
            unlink($item->getPathname());
        }
    }
    rmdir($dir);
}

function copyFilteredTree(string $src, string $dst, callable $shouldSkip): void
{
    if (!is_dir($src)) {
        return;
    }
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }

    $items = scandir($src);
    if ($items === false) {
        return;
    }

    foreach ($items as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        $srcPath = $src . '/' . $entry;
        $dstPath = $dst . '/' . $entry;
        if ($shouldSkip($srcPath, $entry)) {
            continue;
        }
        if (is_dir($srcPath)) {
            copyFilteredTree($srcPath, $dstPath, $shouldSkip);
        } else {
            copy($srcPath, $dstPath);
        }
    }
}

echo "Building InfinityFree production deployment package in dist/...\n";
removeDirRecursive($dist);
mkdir($dist, 0755, true);

// 1. Copy public/ into dist/ (maps to InfinityFree /htdocs/)
copyFilteredTree($root . '/public', $dist, static function (string $srcPath, string $entry): bool {
    $rel = str_replace('\\', '/', $srcPath);
    // Do not bundle local user uploads into deployment package
    if (str_contains($rel, '/public/uploads/') && $entry !== '.htaccess' && $entry !== '.gitkeep' && !is_dir($srcPath)) {
        return true;
    }
    return false;
});

// 2. Copy private application code into dist/_private/ (within open_basedir, blocked via .htaccess)
$privateDir = $dist . '/_private';
mkdir($privateDir, 0755, true);

$privateTargets = ['app', 'config', 'includes', 'vendor'];
foreach ($privateTargets as $dir) {
    copyFilteredTree($root . '/' . $dir, $privateDir . '/' . $dir, static function (string $srcPath, string $entry): bool {
        return str_starts_with($entry, '.env') || $entry === '.git';
    });
}

// Create clean storage structure inside dist/_private/storage
foreach (['logs', 'backups'] as $sub) {
    $target = $privateDir . '/storage/' . $sub;
    mkdir($target, 0755, true);
    copy($root . '/storage/' . $sub . '/.htaccess', $target . '/.htaccess');
    touch($target . '/.gitkeep');
}

// Harden dist/_private/ against any direct HTTP access
file_put_contents($privateDir . '/.htaccess', "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n");
file_put_contents($privateDir . '/index.php', "<?php\nhttp_response_code(403);\nexit('Forbidden');\n");

// 3. Verify InfinityFree size rules & secret exclusion
$forbidden = ['.env', 'tests', 'database', 'phpunit'];
$violations = [];
$fileCount = 0;

$iter = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dist, FilesystemIterator::SKIP_DOTS));
foreach ($iter as $file) {
    if (!$file->isFile()) {
        continue;
    }
    $fileCount++;
    $path = $file->getPathname();
    $rel = substr($path, strlen($dist) + 1);
    $name = $file->getFilename();
    $ext = strtolower($file->getExtension());
    $size = $file->getSize();

    if ($name === '.env' || str_starts_with($name, '.env.')) {
        $violations[] = "Forbidden secret file in dist: {$rel}";
    }
    if ($name === '.htaccess' && $size > 10 * 1024) {
        $violations[] = ".htaccess exceeds InfinityFree 10 KB cap ({$size} bytes): {$rel}";
    }
    if (in_array($ext, ['php', 'html', 'htm', 'js'], true) && $size > 1024 * 1024) {
        $violations[] = "Script/HTML file exceeds InfinityFree 1 MB cap ({$size} bytes): {$rel}";
    }
    if ($size > 10 * 1024 * 1024) {
        $violations[] = "File exceeds InfinityFree 10 MB cap ({$size} bytes): {$rel}";
    }
}

if ($violations !== []) {
    foreach ($violations as $v) {
        fwrite(STDERR, "BUILD VIOLATION: {$v}\n");
    }
    exit(1);
}

echo "Build succeeded: {$fileCount} files packaged in dist/ (InfinityFree limits verified).\n";
