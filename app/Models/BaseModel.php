<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Helpers\Pagination;
use PDO;

abstract class BaseModel
{
    protected string $table = '';

    protected function pdo(): PDO
    {
        return Database::connection();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo()->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return is_array($row) ? $row : null;
    }

    public function countAll(): int
    {
        return (int) $this->pdo()->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    public function deleteById(int $id): bool
    {
        $stmt = $this->pdo()->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Safe paginated query builder with strictly whitelisted ORDER BY column and direction.
     *
     * @param array<string, string> $allowedSorts Map of sort key => SQL column expression
     * @return array{items: array<int, array<string, mixed>>, pagination: Pagination}
     */
    protected function runPaginatedQuery(
        string $selectFrom,
        array $whereClauses,
        array $params,
        array $allowedSorts,
        string $defaultSort,
        string $requestedSort,
        string $requestedDir,
        int $page,
        int $perPage = 10
    ): array {
        $whereSql = $whereClauses !== [] ? ' WHERE ' . implode(' AND ', $whereClauses) : '';

        $countSql = 'SELECT COUNT(*) ' . $selectFrom . $whereSql;
        $countStmt = $this->pdo()->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $pagination = new Pagination($total, $page, $perPage);

        $sortColumn = $allowedSorts[$requestedSort] ?? $allowedSorts[$defaultSort];
        $direction = strtoupper($requestedDir) === 'DESC' ? 'DESC' : 'ASC';

        $sql = 'SELECT ' . $this->selectColumns() . ' ' . $selectFrom . $whereSql
            . " ORDER BY {$sortColumn} {$direction}, t.id DESC LIMIT {$pagination->perPage} OFFSET {$pagination->offset}";

        $stmt = $this->pdo()->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'items' => is_array($items) ? $items : [],
            'pagination' => $pagination,
        ];
    }

    protected function selectColumns(): string
    {
        return 't.*';
    }
}
