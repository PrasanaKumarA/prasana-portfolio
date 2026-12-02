<?php

declare(strict_types=1);

namespace App\Core;

final class Response
{
    /** @var array<string, string> */
    private array $headers;

    public function __construct(
        private string $body = '',
        private int $status = 200,
        array $headers = [],
        private ?string $filePath = null
    ) {
        $this->headers = $headers;
    }

    public static function html(string $html, int $status = 200, array $headers = []): self
    {
        return new self(
            $html,
            $status,
            array_merge(['Content-Type' => 'text/html; charset=UTF-8'], $headers)
        );
    }

    public static function text(string $text, int $status = 200, array $headers = []): self
    {
        return new self(
            $text,
            $status,
            array_merge(['Content-Type' => 'text/plain; charset=UTF-8'], $headers)
        );
    }

    public static function xml(string $xml, int $status = 200, array $headers = []): self
    {
        return new self(
            $xml,
            $status,
            array_merge(['Content-Type' => 'application/xml; charset=UTF-8'], $headers)
        );
    }

    public static function json(array $data, int $status = 200, array $headers = []): self
    {
        $encoded = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        return new self(
            $encoded === false ? '{}' : $encoded,
            $status,
            array_merge(['Content-Type' => 'application/json; charset=UTF-8'], $headers)
        );
    }

    public static function redirect(string $location, int $status = 302): self
    {
        return new self('', $status, ['Location' => $location]);
    }

    public static function fileDownload(string $filePath, string $downloadName, string $mimeType = 'application/pdf'): self
    {
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $downloadName) ?: 'download';
        return new self('', 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . $safeName . '"',
            'Content-Length' => (string) filesize($filePath),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ], $filePath);
    }

    public function withHeader(string $name, string $value): self
    {
        $clone = clone $this;
        $clone->headers[$name] = $value;
        return $clone;
    }

    public function status(): int
    {
        return $this->status;
    }

    public function body(): string
    {
        return $this->body;
    }

    /** @return array<string, string> */
    public function headers(): array
    {
        return $this->headers;
    }

    public function header(string $name): ?string
    {
        foreach ($this->headers as $key => $val) {
            if (strcasecmp($key, $name) === 0) {
                return $val;
            }
        }
        return null;
    }

    public function send(): void
    {
        if (!headers_sent()) {
            http_response_code($this->status);
            foreach ($this->headers as $name => $value) {
                header($name . ': ' . $value);
            }
        }

        if ($this->filePath !== null && is_file($this->filePath)) {
            readfile($this->filePath);
            return;
        }

        echo $this->body;
    }
}
