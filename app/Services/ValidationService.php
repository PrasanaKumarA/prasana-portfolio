<?php

declare(strict_types=1);

namespace App\Services;

final class ValidationService
{
    /** @var array<string, string> */
    private array $errors = [];

    public function required(string $field, mixed $value, string $label): self
    {
        $str = trim((string) ($value ?? ''));
        if ($str === '') {
            $this->errors[$field] = $label . ' is required.';
        }
        return $this;
    }

    public function maxLength(string $field, mixed $value, int $max, string $label): self
    {
        $str = (string) ($value ?? '');
        if (mb_strlen($str) > $max) {
            $this->errors[$field] = $label . ' must not exceed ' . $max . ' characters.';
        }
        return $this;
    }

    public function minLength(string $field, mixed $value, int $min, string $label): self
    {
        $str = trim((string) ($value ?? ''));
        if ($str !== '' && mb_strlen($str) < $min) {
            $this->errors[$field] = $label . ' must be at least ' . $min . ' characters.';
        }
        return $this;
    }

    public function email(string $field, mixed $value, string $label = 'Email'): self
    {
        $str = trim((string) ($value ?? ''));
        if ($str !== '' && filter_var($str, FILTER_VALIDATE_EMAIL) === false) {
            $this->errors[$field] = $label . ' must be a valid email address.';
        }
        return $this;
    }

    public function safeUrl(string $field, mixed $value, string $label = 'URL', bool $allowMailto = false): self
    {
        $str = trim((string) ($value ?? ''));
        if ($str === '') {
            return $this;
        }

        if ($allowMailto && str_starts_with(strtolower($str), 'mailto:')) {
            $emailPart = substr($str, 7);
            if (filter_var($emailPart, FILTER_VALIDATE_EMAIL) === false) {
                $this->errors[$field] = $label . ' contains an invalid mailto email address.';
            }
            return $this;
        }

        if (filter_var($str, FILTER_VALIDATE_URL) === false) {
            $this->errors[$field] = $label . ' must be a valid URL.';
            return $this;
        }

        $scheme = strtolower((string) parse_url($str, PHP_URL_SCHEME));
        if (!in_array($scheme, ['http', 'https'], true)) {
            $this->errors[$field] = $label . ' must begin with http:// or https://.';
        }
        return $this;
    }

    public function date(string $field, mixed $value, string $label = 'Date'): self
    {
        $str = trim((string) ($value ?? ''));
        if ($str === '') {
            return $this;
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $str)) {
            $this->errors[$field] = $label . ' must be a valid YYYY-MM-DD date.';
            return $this;
        }
        [$y, $m, $d] = array_map('intval', explode('-', $str));
        if (!checkdate($m, $d, $y)) {
            $this->errors[$field] = $label . ' is not a valid calendar date.';
        }
        return $this;
    }

    public function inList(string $field, mixed $value, array $allowed, string $label): self
    {
        $str = (string) ($value ?? '');
        if (!in_array($str, $allowed, true)) {
            $this->errors[$field] = $label . ' has an invalid value.';
        }
        return $this;
    }

    public function passwordStrength(string $field, string $password, string $label = 'Password'): self
    {
        if (strlen($password) < 10) {
            $this->errors[$field] = $label . ' must be at least 10 characters long.';
            return $this;
        }
        $hasUpper = preg_match('/[A-Z]/', $password) === 1;
        $hasLower = preg_match('/[a-z]/', $password) === 1;
        $hasDigit = preg_match('/[0-9]/', $password) === 1;
        if (!$hasUpper || !$hasLower || !$hasDigit) {
            $this->errors[$field] = $label . ' must include uppercase, lowercase, and numeric characters.';
        }
        return $this;
    }

    public function addError(string $field, string $message): self
    {
        $this->errors[$field] = $message;
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }
}
