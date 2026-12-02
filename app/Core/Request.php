<?php

declare(strict_types=1);

namespace App\Core;

final class Request
{
    public function __construct(
        private string $method,
        private string $path,
        private array $query = [],
        private array $post = [],
        private array $files = [],
        private array $headers = [],
        private array $server = []
    ) {
        $this->method = strtoupper($method);
        $this->path = self::normalizePath($path);
    }

    public static function fromGlobals(): self
    {
        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        $rawUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $parsedPath = parse_url($rawUri, PHP_URL_PATH);
        $path = is_string($parsedPath) ? $parsedPath : '/';

        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $headerName = str_replace('_', '-', strtolower(substr($key, 5)));
                $headers[$headerName] = (string) $value;
            }
        }

        return new self($method, $path, $_GET, $_POST, $_FILES, $headers, $_SERVER);
    }

    public static function normalizePath(string $path): string
    {
        $path = preg_replace('#/+#', '/', $path) ?? '/';
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }
        return $path === '' ? '/' : $path;
    }

    public function method(): string
    {
        return $this->method;
    }

    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    public function path(): string
    {
        return $this->path;
    }

    public function query(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->query;
        }
        return $this->query[$key] ?? $default;
    }

    public function post(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->post;
        }
        return $this->post[$key] ?? $default;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $this->query[$key] ?? $default;
    }

    public function file(string $key): ?array
    {
        $file = $this->files[$key] ?? null;
        return is_array($file) ? $file : null;
    }

    public function files(): array
    {
        return $this->files;
    }

    public function header(string $name, ?string $default = null): ?string
    {
        return $this->headers[strtolower($name)] ?? $default;
    }

    public function server(string $key, mixed $default = null): mixed
    {
        return $this->server[$key] ?? $default;
    }

    public function clientIp(): string
    {
        $ip = (string) ($this->server['REMOTE_ADDR'] ?? '127.0.0.1');
        if (filter_var($ip, FILTER_VALIDATE_IP) !== false) {
            return $ip;
        }
        return '127.0.0.1';
    }

    public function userAgent(): string
    {
        $ua = (string) ($this->server['HTTP_USER_AGENT'] ?? $this->header('user-agent', 'Unknown'));
        return mb_substr($ua, 0, 250);
    }

    public function isHttps(): bool
    {
        $https = strtolower((string) ($this->server['HTTPS'] ?? ''));
        if ($https === 'on' || $https === '1') {
            return true;
        }
        if ((string) ($this->server['SERVER_PORT'] ?? '') === '443') {
            return true;
        }
        return strtolower((string) $this->header('x-forwarded-proto', '')) === 'https';
    }

    public function host(): string
    {
        $host = (string) ($this->server['HTTP_HOST'] ?? $this->header('host', 'localhost'));
        $host = preg_replace('/[^a-zA-Z0-9.\-:]/', '', $host) ?? 'localhost';
        return $host !== '' ? $host : 'localhost';
    }

    public function baseUrl(): string
    {
        $scheme = $this->isHttps() ? 'https' : 'http';
        return $scheme . '://' . $this->host();
    }

    public function wantsJson(): bool
    {
        $accept = strtolower((string) $this->header('accept', ''));
        $xrw = strtolower((string) $this->header('x-requested-with', ''));
        return str_contains($accept, 'application/json') || $xrw === 'xmlhttprequest';
    }
}
