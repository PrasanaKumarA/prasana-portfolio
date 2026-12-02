<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';

use App\Services\AuthService;
use App\Services\ValidationService;

$options = getopt('', ['name:', 'username:', 'email:', 'password:', 'sql-only', 'help']);
if (isset($options['help'])) {
    echo "Usage: php scripts/bootstrap-admin.php [--name=...] [--username=...] [--email=...] [--password=...] [--sql-only]\n";
    exit(0);
}

$sqlOnly = isset($options['sql-only']);
$auth = new AuthService();

if (!$sqlOnly && $auth->hasAnyAdmin()) {
    fwrite(STDERR, "Error: An administrator account already exists. Use the Admin Panel Account Settings to update credentials.\n");
    exit(1);
}

$prompt = static function (string $label, bool $hidden = false): string {
    echo $label;
    if ($hidden && function_exists('readline')) {
        system('stty -echo 2>/dev/null');
        $val = trim((string) fgets(STDIN));
        system('stty echo 2>/dev/null');
        echo "\n";
        return $val;
    }
    return trim((string) fgets(STDIN));
};

$name = (string) ($options['name'] ?? $prompt('Full Name [Prasana Kumar A]: '));
if ($name === '') {
    $name = 'Prasana Kumar A';
}
$username = (string) ($options['username'] ?? $prompt('Admin Username: '));
$email = (string) ($options['email'] ?? $prompt('Admin Email: '));
$password = (string) ($options['password'] ?? $prompt('Admin Password (min 10 chars, upper/lower/digit): ', true));

$v = (new ValidationService())
    ->required('name', $name, 'Full Name')
    ->required('username', $username, 'Username')
    ->minLength('username', $username, 3, 'Username')
    ->required('email', $email, 'Email')
    ->email('email', $email, 'Email')
    ->passwordStrength('password', $password, 'Password');

if ($v->fails()) {
    foreach ($v->errors() as $err) {
        fwrite(STDERR, "Validation error: {$err}\n");
    }
    exit(1);
}

if ($sqlOnly) {
    $pdo = \App\Core\Database::connection();
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = sprintf(
        "INSERT INTO admins (name, username, email, password_hash, is_active) VALUES (%s, %s, %s, %s, 1);\n",
        $pdo->quote($name),
        $pdo->quote($username),
        $pdo->quote(strtolower($email)),
        $pdo->quote($hash)
    );
    echo $sql;
    exit(0);
}

$result = $auth->createInitialAdmin($name, $username, $email, $password);
if (!$result['ok']) {
    fwrite(STDERR, "Error: " . ($result['error'] ?? 'Bootstrap failed.') . "\n");
    exit(1);
}

echo "Administrator account created successfully (ID: {$result['admin_id']}).\n";
