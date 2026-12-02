<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Env;
use App\Core\Session;
use App\Services\CsrfService;

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return Env::get($key, $default);
    }
}

if (!function_exists('env_bool')) {
    function env_bool(string $key, bool $default = false): bool
    {
        $val = Env::get($key, null);
        if ($val === null) {
            return $default;
        }
        if (is_bool($val)) {
            return $val;
        }
        $normalized = strtolower(trim((string) $val));
        if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
            return true;
        }
        if (in_array($normalized, ['0', 'false', 'no', 'off', ''], true)) {
            return false;
        }
        return $default;
    }
}

if (!function_exists('config')) {
    function config(string $path, mixed $default = null): mixed
    {
        return Config::get($path, $default);
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = '/'): string
    {
        $path = '/' . ltrim($path, '/');
        return $path === '/' ? '/' : $path;
    }
}

if (!function_exists('absolute_url')) {
    function absolute_url(string $path = '/', ?string $baseOverride = null): string
    {
        $base = rtrim((string) ($baseOverride ?: config('app.url', 'http://localhost:8000')), '/');
        $cleanPath = '/' . ltrim($path, '/');
        return $base . ($cleanPath === '/' ? '/' : $cleanPath);
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $relativePath): string
    {
        return '/assets/' . ltrim($relativePath, '/');
    }
}

if (!function_exists('upload_url')) {
    function upload_url(?string $relativePath): ?string
    {
        if ($relativePath === null || trim($relativePath) === '') {
            return null;
        }
        return '/uploads/' . ltrim($relativePath, '/');
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
        $text = trim($text, '-');
        return $text !== '' ? $text : 'item-' . bin2hex(random_bytes(3));
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $date, string $format = 'M Y'): string
    {
        if ($date === null || trim($date) === '') {
            return '';
        }
        $ts = strtotime($date);
        return $ts === false ? $date : date($format, $ts);
    }
}

if (!function_exists('app_log')) {
    function app_log(string $level, string $message, array $context = []): void
    {
        $logDir = defined('PRIVATE_PATH') ? PRIVATE_PATH . '/storage/logs' : __DIR__ . '/../../storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0750, true);
        }
        $line = sprintf(
            "[%s] [%s] %s%s\n",
            date('Y-m-d H:i:s'),
            strtoupper($level),
            $message,
            $context !== [] ? ' ' . json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : ''
        );
        @file_put_contents($logDir . '/app.log', $line, FILE_APPEND | LOCK_EX);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return CsrfService::token();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): string
    {
        $old = Session::getOld();
        return e((string) ($old[$key] ?? $default));
    }
}
