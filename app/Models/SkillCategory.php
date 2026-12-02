<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class SkillCategory extends BaseModel
{
    protected string $table = 'skill_categories';

    /** @return array<int, array<string, mixed>> */
    public function allActive(): array
    {
        $stmt = $this->pdo()->query(
            'SELECT * FROM skill_categories WHERE is_active = 1 ORDER BY display_order ASC, id ASC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /** @return array<int, array<string, mixed>> */
    public function allOrdered(): array
    {
        $stmt = $this->pdo()->query('SELECT * FROM skill_categories ORDER BY display_order ASC, id ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    protected function selectColumns(): string
    {
        return 't.*, (SELECT COUNT(*) FROM skills s WHERE s.category_id = t.id) AS skills_count';
    }

    public function paginateList(string $search, string $status, string $sort, string $dir, int $page, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(t.name LIKE :q1 OR t.description LIKE :q2)';
            $params['q1'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
        }
        if ($status === 'active') {
            $where[] = 't.is_active = 1';
        } elseif ($status === 'inactive') {
            $where[] = 't.is_active = 0';
        }

        return $this->runPaginatedQuery(
            'FROM skill_categories t',
            $where,
            $params,
            [
                'order' => 't.display_order',
                'name' => 't.name',
                'status' => 't.is_active',
            ],
            'order',
            $sort,
            $dir,
            $page,
            $perPage
        );
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo()->prepare(
            'INSERT INTO skill_categories (name, slug, description, icon, display_order, is_active)
             VALUES (:name, :slug, :description, :icon, :display_order, :is_active)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
            'description' => $data['description'],
            'icon' => $data['icon'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
        ]);
        return (int) $this->pdo()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo()->prepare(
            'UPDATE skill_categories
             SET name = :name, slug = :slug, description = :description, icon = :icon, display_order = :display_order, is_active = :is_active
             WHERE id = :id'
        );
        return $stmt->execute([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name'], $id),
            'description' => $data['description'],
            'icon' => $data['icon'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
            'id' => $id,
        ]);
    }

    public function countSkills(int $categoryId): int
    {
        $stmt = $this->pdo()->prepare('SELECT COUNT(*) FROM skills WHERE category_id = :id');
        $stmt->execute(['id' => $categoryId]);
        return (int) $stmt->fetchColumn();
    }

    private function uniqueSlug(string $name, ?int $excludeId = null): string
    {
        $base = slugify($name);
        $slug = $base;
        $i = 2;
        while (true) {
            $sql = 'SELECT COUNT(*) FROM skill_categories WHERE slug = :slug' . ($excludeId ? ' AND id != :id' : '');
            $stmt = $this->pdo()->prepare($sql);
            $params = ['slug' => $slug];
            if ($excludeId !== null) {
                $params['id'] = $excludeId;
            }
            $stmt->execute($params);
            if ((int) $stmt->fetchColumn() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
