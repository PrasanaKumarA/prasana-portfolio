<?php

declare(strict_types=1);

namespace App\Core;

final class Config
{
    /** @var array<string, array<string, mixed>> */
    private static array $cache = [];

    public static function get(string $path, mixed $default = null): mixed
    {
        $segments = explode('.', $path);
        $file = array_shift($segments);
        if ($file === null || $file === '') {
            return $default;
        }

        if (!isset(self::$cache[$file])) {
            $base = defined('PRIVATE_PATH') ? PRIVATE_PATH : dirname(__DIR__, 2);
            $configFile = $base . '/config/' . $file . '.php';
            self::$cache[$file] = is_file($configFile) ? (array) require $configFile : [];
        }

        $value = self::$cache[$file];
        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    public static function reset(): void
    {
        self::$cache = [];
    }
}
