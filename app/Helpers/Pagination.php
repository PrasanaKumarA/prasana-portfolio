<?php

declare(strict_types=1);

namespace App\Helpers;

final class Pagination
{
    public readonly int $page;
    public readonly int $perPage;
    public readonly int $total;
    public readonly int $totalPages;
    public readonly int $offset;

    public function __construct(int $total, int $page = 1, int $perPage = 10)
    {
        $this->total = max(0, $total);
        $this->perPage = max(1, min(100, $perPage));
        $this->totalPages = max(1, (int) ceil($this->total / $this->perPage));
        $this->page = max(1, min($page, $this->totalPages));
        $this->offset = ($this->page - 1) * $this->perPage;
    }

    public function hasPages(): bool
    {
        return $this->totalPages > 1;
    }

    public function hasPrev(): bool
    {
        return $this->page > 1;
    }

    public function hasNext(): bool
    {
        return $this->page < $this->totalPages;
    }

    public function pageUrl(string $basePath, int $targetPage, array $query = []): string
    {
        $params = array_merge($query, ['page' => max(1, $targetPage)]);
        $params = array_filter($params, static fn ($v) => $v !== null && $v !== '');
        return $basePath . ($params !== [] ? '?' . http_build_query($params) : '');
    }
}
