<?php

declare(strict_types=1);

namespace App\Core;

final class Env
{
    /** @var array<string, string> */
    private static array $values = [];

    public static function load(string $filePath): void
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            return;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            if (!str_contains($trimmed, '=')) {
                continue;
            }

            [$name, $value] = explode('=', $trimmed, 2);
            $name = trim($name);
            if (str_starts_with($name, 'export ')) {
                $name = trim(substr($name, 7));
            }
            $value = trim($value);

            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"') && strlen($value) >= 2) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'") && strlen($value) >= 2)
            ) {
                $value = substr($value, 1, -1);
            }

            self::$values[$name] = $value;
            if (getenv($name) === false && !array_key_exists($name, $_ENV)) {
                $_ENV[$name] = $value;
            }
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $envVal = getenv($key);
        if ($envVal !== false) {
            return $envVal;
        }
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }
        if (array_key_exists($key, self::$values)) {
            return self::$values[$key];
        }
        return $default;
    }

    public static function set(string $key, string $value): void
    {
        self::$values[$key] = $value;
        $_ENV[$key] = $value;
        putenv($key . '=' . $value);
    }

    public static function reset(): void
    {
        self::$values = [];
    }
}
