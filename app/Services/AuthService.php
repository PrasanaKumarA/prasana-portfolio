<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Config;
use App\Core\Database;
use App\Core\Request;
use App\Core\Session;
use PDO;

final class AuthService
{
    private const SESSION_ADMIN_ID = '_admin_id';
    private const SESSION_LOGIN_AT = '_admin_login_at';
    private const DUMMY_HASH = '$2y$10$abcdefghijklmnopqrstuvABCDEFGHIJKLMNOPQRSTUVWXYZ01234';

    public function __construct(
        private RateLimiterService $rateLimiter = new RateLimiterService(),
        private AuditLogService $auditLog = new AuditLogService()
    ) {
    }

    /** @return array{ok: bool, error?: string, admin?: array<string, mixed>} */
    public function attemptLogin(string $identity, string $password, Request $request): array
    {
        $identity = trim($identity);
        $ip = $request->clientIp();
        $scopeIp = 'login_ip';
        $scopeUser = 'login_user';
        $userKey = $ip . '|' . strtolower($identity);

        $maxAttempts = (int) Config::get('security.rate_limits.login_max_attempts', 5);
        $lockoutSeconds = (int) Config::get('security.rate_limits.login_lockout_seconds', 900);

        if ($this->rateLimiter->isBlocked($scopeIp, $ip) || $this->rateLimiter->isBlocked($scopeUser, $userKey)) {
            $remaining = max(
                $this->rateLimiter->remainingLockoutSeconds($scopeIp, $ip),
                $this->rateLimiter->remainingLockoutSeconds($scopeUser, $userKey)
            );
            $minutes = max(1, (int) ceil($remaining / 60));
            return [
                'ok' => false,
                'error' => "Too many failed login attempts. Please try again in {$minutes} minute(s).",
            ];
        }

        if ($identity === '' || $password === '') {
            return [
                'ok' => false,
                'error' => 'Invalid credentials. Please verify your username/email and password.',
            ];
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT id, name, username, email, password_hash, is_active
             FROM admins
             WHERE username = :u OR email = :e
             LIMIT 1'
        );
        $stmt->execute(['u' => $identity, 'e' => $identity]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        $hash = is_array($admin) ? (string) $admin['password_hash'] : self::DUMMY_HASH;
        $passwordMatches = password_verify($password, $hash);

        if (!is_array($admin) || !$passwordMatches || (int) $admin['is_active'] !== 1) {
            $this->rateLimiter->hit($scopeIp, $ip, $maxAttempts * 2, $lockoutSeconds);
            $this->rateLimiter->hit($scopeUser, $userKey, $maxAttempts, $lockoutSeconds);
            $this->auditLog->record(
                'login_failed',
                'admin',
                is_array($admin) ? (int) $admin['id'] : null,
                'Failed login attempt for identity: ' . mb_substr($identity, 0, 100),
                is_array($admin) ? (int) $admin['id'] : null,
                $request
            );

            return [
                'ok' => false,
                'error' => 'Invalid credentials. Please verify your username/email and password.',
            ];
        }

        $this->rateLimiter->clear($scopeIp, $ip);
        $this->rateLimiter->clear($scopeUser, $userKey);

        if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $rehashStmt = $pdo->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
            $rehashStmt->execute(['hash' => $newHash, 'id' => $admin['id']]);
        }

        $lastLoginStmt = $pdo->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = :id');
        $lastLoginStmt->execute(['id' => $admin['id']]);

        Session::regenerate();
        CsrfService::rotate();
        Session::set(self::SESSION_ADMIN_ID, (int) $admin['id']);
        Session::set(self::SESSION_LOGIN_AT, time());

        $this->auditLog->record(
            'login_success',
            'admin',
            (int) $admin['id'],
            'Admin logged in successfully',
            (int) $admin['id'],
            $request
        );

        unset($admin['password_hash']);
        return ['ok' => true, 'admin' => $admin];
    }

    public function logout(?Request $request = null): void
    {
        $adminId = $this->id();
        if ($adminId !== null) {
            $this->auditLog->record('logout', 'admin', $adminId, 'Admin logged out', $adminId, $request);
        }
        Session::destroy();
    }

    public function id(): ?int
    {
        $id = Session::get(self::SESSION_ADMIN_ID);
        return is_int($id) && $id > 0 ? $id : (is_numeric($id) && (int) $id > 0 ? (int) $id : null);
    }

    /** @return array<string, mixed>|null */
    public function user(): ?array
    {
        $id = $this->id();
        if ($id === null) {
            return null;
        }

        $loginAt = (int) Session::get(self::SESSION_LOGIN_AT, 0);
        $maxLifetime = (int) Config::get('security.session.lifetime', 3600);
        if ($loginAt > 0 && (time() - $loginAt) > $maxLifetime) {
            Session::destroy();
            return null;
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT id, name, username, email, is_active, last_login_at, created_at
             FROM admins
             WHERE id = :id AND is_active = 1
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!is_array($admin)) {
            Session::destroy();
            return null;
        }

        return $admin;
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function hasAnyAdmin(): bool
    {
        $pdo = Database::connection();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
        return $count > 0;
    }

    /** @return array{ok: bool, error?: string, admin_id?: int} */
    public function createInitialAdmin(
        string $name,
        string $username,
        string $email,
        string $password,
        ?Request $request = null
    ): array {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $count = (int) $pdo->query('SELECT COUNT(*) FROM admins FOR UPDATE')->fetchColumn();
            if ($count > 0) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'An administrator account already exists.'];
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO admins (name, username, email, password_hash, is_active)
                 VALUES (:name, :username, :email, :password_hash, 1)'
            );
            $stmt->execute([
                'name' => trim($name),
                'username' => trim($username),
                'email' => strtolower(trim($email)),
                'password_hash' => $hash,
            ]);

            $adminId = (int) $pdo->lastInsertId();
            $pdo->commit();

            $this->auditLog->record(
                'admin_bootstrap',
                'admin',
                $adminId,
                'Initial administrator account created',
                $adminId,
                $request
            );

            return ['ok' => true, 'admin_id' => $adminId];
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            app_log('error', 'Failed initial admin bootstrap', ['error' => $e->getMessage()]);
            return ['ok' => false, 'error' => 'Failed to create administrator account.'];
        }
    }

    public function verifyPassword(int $adminId, string $password): bool
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $adminId]);
        $hash = $stmt->fetchColumn();
        return is_string($hash) && password_verify($password, $hash);
    }

    public function updatePassword(int $adminId, string $newPassword, ?Request $request = null): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
        $stmt->execute([
            'hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            'id' => $adminId,
        ]);
        Session::regenerate();
        $this->auditLog->record('password_changed', 'admin', $adminId, 'Administrator password updated', $adminId, $request);
    }
}
