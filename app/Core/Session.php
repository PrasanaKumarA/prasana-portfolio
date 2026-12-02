<?php

declare(strict_types=1);

namespace App\Core;

final class Session
{
    private static bool $started = false;
    private static bool $memoryMode = false;
    private static string $memoryId = '';
    /** @var array<string, mixed> */
    private static array $memoryStore = [];

    public static function enableMemoryMode(bool $enabled = true): void
    {
        self::$memoryMode = $enabled;
        if ($enabled && self::$memoryId === '') {
            self::$memoryId = bin2hex(random_bytes(16));
        }
        self::$started = $enabled;
    }

    public static function resetMemory(): void
    {
        self::$memoryStore = [];
        self::$memoryId = bin2hex(random_bytes(16));
        self::$started = true;
    }

    public static function start(?Request $request = null): void
    {
        if (self::$memoryMode || (PHP_SAPI === 'cli' && defined('APP_TESTING') && APP_TESTING === true)) {
            if (!self::$memoryMode) {
                self::enableMemoryMode(true);
            }
            return;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }

        $cfg = Config::get('security.session', []);
        $name = (string) ($cfg['name'] ?? 'PKA_PORTFOLIO_SID');
        $lifetime = (int) ($cfg['lifetime'] ?? 3600);
        $secure = (bool) ($cfg['secure'] ?? false);
        if (!$secure && $request !== null && $request->isHttps()) {
            $secure = true;
        }
        $httponly = (bool) ($cfg['httponly'] ?? true);
        $samesite = (string) ($cfg['samesite'] ?? 'Lax');

        if (!headers_sent()) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.cookie_httponly', $httponly ? '1' : '0');
            ini_set('session.gc_maxlifetime', (string) $lifetime);

            session_name($name);
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => $secure,
                'httponly' => $httponly,
                'samesite' => $samesite,
            ]);
            session_start();
        }

        self::$started = true;
    }

    public static function id(): string
    {
        if (self::$memoryMode) {
            return self::$memoryId;
        }
        return session_id() ?: '';
    }

    public static function regenerate(): void
    {
        if (self::$memoryMode) {
            self::$memoryId = bin2hex(random_bytes(16));
            return;
        }
        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
            session_regenerate_id(true);
        }
    }

    public static function destroy(): void
    {
        if (self::$memoryMode) {
            self::$memoryStore = [];
            self::$memoryId = bin2hex(random_bytes(16));
            return;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            if (!headers_sent() && ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    [
                        'expires' => time() - 42000,
                        'path' => $params['path'] ?: '/',
                        'domain' => $params['domain'] ?: '',
                        'secure' => (bool) $params['secure'],
                        'httponly' => (bool) $params['httponly'],
                        'samesite' => $params['samesite'] ?? 'Lax',
                    ]
                );
            }
            session_destroy();
        }
        self::$started = false;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::ensureStarted();
        $bag = self::$memoryMode ? self::$memoryStore : ($_SESSION ?? []);
        return $bag[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        self::ensureStarted();
        if (self::$memoryMode) {
            self::$memoryStore[$key] = $value;
            return;
        }
        $_SESSION[$key] = $value;
    }

    public static function has(string $key): bool
    {
        self::ensureStarted();
        $bag = self::$memoryMode ? self::$memoryStore : ($_SESSION ?? []);
        return array_key_exists($key, $bag);
    }

    public static function remove(string $key): void
    {
        self::ensureStarted();
        if (self::$memoryMode) {
            unset(self::$memoryStore[$key]);
            return;
        }
        unset($_SESSION[$key]);
    }

    public static function flash(string $type, string $message): void
    {
        $flashes = (array) self::get('_flashes', []);
        $flashes[] = ['type' => $type, 'message' => $message];
        self::set('_flashes', $flashes);
    }

    /** @return array<int, array{type: string, message: string}> */
    public static function pullFlashes(): array
    {
        $flashes = (array) self::get('_flashes', []);
        self::remove('_flashes');
        return $flashes;
    }

    public static function setOld(array $input): void
    {
        unset($input['_csrf_token'], $input['password'], $input['current_password'], $input['new_password'], $input['confirm_password']);
        self::set('_old_input', $input);
    }

    public static function getOld(): array
    {
        return (array) self::get('_old_input', []);
    }

    public static function clearOld(): void
    {
        self::remove('_old_input');
    }

    public static function setErrors(array $errors): void
    {
        self::set('_validation_errors', $errors);
    }

    public static function pullErrors(): array
    {
        $errors = (array) self::get('_validation_errors', []);
        self::remove('_validation_errors');
        return $errors;
    }

    private static function ensureStarted(): void
    {
        if (!self::$started) {
            self::start();
        }
    }
}
