<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Skill extends BaseModel
{
    protected string $table = 'skills';

    /** @return array<int, array<string, mixed>> */
    public function allActiveGrouped(): array
    {
        $catModel = new SkillCategory();
        $categories = $catModel->allActive();

        $stmt = $this->pdo()->query(
            'SELECT * FROM skills WHERE is_active = 1 ORDER BY display_order ASC, id ASC'
        );
        $skills = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $byCategory = [];
        foreach ($skills as $skill) {
            $byCategory[(int) $skill['category_id']][] = $skill;
        }

        foreach ($categories as &$cat) {
            $cat['skills'] = $byCategory[(int) $cat['id']] ?? [];
        }

        return $categories;
    }

    /** @return array<int, array<string, mixed>> */
    public function featured(): array
    {
        $stmt = $this->pdo()->query(
            'SELECT s.*, c.name AS category_name
             FROM skills s
             INNER JOIN skill_categories c ON c.id = s.category_id
             WHERE s.is_active = 1 AND s.is_featured = 1 AND c.is_active = 1
             ORDER BY s.display_order ASC, s.id ASC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    protected function selectColumns(): string
    {
        return 't.*, c.name AS category_name';
    }

    public function paginateList(
        string $search,
        string $categoryId,
        string $status,
        string $sort,
        string $dir,
        int $page,
        int $perPage = 12
    ): array {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(t.name LIKE :q1 OR c.name LIKE :q2)';
            $params['q1'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
        }
        if ($categoryId !== '' && ctype_digit($categoryId)) {
            $where[] = 't.category_id = :cat';
            $params['cat'] = (int) $categoryId;
        }
        if ($status === 'active') {
            $where[] = 't.is_active = 1';
        } elseif ($status === 'inactive') {
            $where[] = 't.is_active = 0';
        } elseif ($status === 'featured') {
            $where[] = 't.is_featured = 1';
        }

        return $this->runPaginatedQuery(
            'FROM skills t INNER JOIN skill_categories c ON c.id = t.category_id',
            $where,
            $params,
            [
                'order' => 't.display_order',
                'name' => 't.name',
                'category' => 'c.name',
                'featured' => 't.is_featured',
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
            'INSERT INTO skills (category_id, name, icon, is_featured, display_order, is_active)
             VALUES (:category_id, :name, :icon, :is_featured, :display_order, :is_active)'
        );
        $stmt->execute([
            'category_id' => (int) $data['category_id'],
            'name' => $data['name'],
            'icon' => $data['icon'],
            'is_featured' => (int) $data['is_featured'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
        ]);
        return (int) $this->pdo()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo()->prepare(
            'UPDATE skills
             SET category_id = :category_id, name = :name, icon = :icon, is_featured = :is_featured, display_order = :display_order, is_active = :is_active
             WHERE id = :id'
        );
        return $stmt->execute([
            'category_id' => (int) $data['category_id'],
            'name' => $data['name'],
            'icon' => $data['icon'],
            'is_featured' => (int) $data['is_featured'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
            'id' => $id,
        ]);
    }
}
