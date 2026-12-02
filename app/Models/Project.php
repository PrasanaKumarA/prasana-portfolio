<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Project extends BaseModel
{
    protected string $table = 'projects';

    /** @return array<int, array<string, mixed>> */
    public function allVisible(): array
    {
        $stmt = $this->pdo()->query(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM projects p
             INNER JOIN project_categories c ON c.id = p.category_id
             WHERE p.is_visible = 1 AND c.is_active = 1
             ORDER BY p.is_featured DESC, p.display_order ASC, p.id DESC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function findVisibleBySlug(string $slug): ?array
    {
        $stmt = $this->pdo()->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM projects p
             INNER JOIN project_categories c ON c.id = p.category_id
             WHERE p.slug = :slug AND p.is_visible = 1 AND c.is_active = 1
             LIMIT 1'
        );
        $stmt->execute(['slug' => $slug]);
        $project = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($project)) {
            return null;
        }

        $imgModel = new ProjectImage();
        $project['gallery'] = $imgModel->forProject((int) $project['id']);
        return $project;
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
        int $perPage = 10
    ): array {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(t.title LIKE :q1 OR t.short_description LIKE :q2 OR t.tech_stack LIKE :q3)';
            $params['q1'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
            $params['q3'] = '%' . $search . '%';
        }
        if ($categoryId !== '' && ctype_digit($categoryId)) {
            $where[] = 't.category_id = :cat';
            $params['cat'] = (int) $categoryId;
        }
        if (in_array($status, ['completed', 'in_progress', 'planned', 'archived'], true)) {
            $where[] = 't.status = :status';
            $params['status'] = $status;
        } elseif ($status === 'visible') {
            $where[] = 't.is_visible = 1';
        } elseif ($status === 'hidden') {
            $where[] = 't.is_visible = 0';
        } elseif ($status === 'featured') {
            $where[] = 't.is_featured = 1';
        }

        return $this->runPaginatedQuery(
            'FROM projects t INNER JOIN project_categories c ON c.id = t.category_id',
            $where,
            $params,
            [
                'order' => 't.display_order',
                'title' => 't.title',
                'category' => 'c.name',
                'status' => 't.status',
                'featured' => 't.is_featured',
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
            'INSERT INTO projects (
                category_id, title, slug, short_description, description, tech_stack,
                thumbnail_path, github_url, live_url, status, start_date, completion_date,
                is_featured, is_visible, display_order
             ) VALUES (
                :category_id, :title, :slug, :short_description, :description, :tech_stack,
                :thumbnail_path, :github_url, :live_url, :status, :start_date, :completion_date,
                :is_featured, :is_visible, :display_order
             )'
        );
        $stmt->execute([
            'category_id' => (int) $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['title']),
            'short_description' => $data['short_description'],
            'description' => $data['description'],
            'tech_stack' => $data['tech_stack'],
            'thumbnail_path' => $data['thumbnail_path'],
            'github_url' => $data['github_url'] !== '' ? $data['github_url'] : null,
            'live_url' => $data['live_url'] !== '' ? $data['live_url'] : null,
            'status' => $data['status'],
            'start_date' => $data['start_date'] !== '' ? $data['start_date'] : null,
            'completion_date' => $data['completion_date'] !== '' ? $data['completion_date'] : null,
            'is_featured' => (int) $data['is_featured'],
            'is_visible' => (int) $data['is_visible'],
            'display_order' => (int) $data['display_order'],
        ]);
        return (int) $this->pdo()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo()->prepare(
            'UPDATE projects SET
                category_id = :category_id,
                title = :title,
                slug = :slug,
                short_description = :short_description,
                description = :description,
                tech_stack = :tech_stack,
                thumbnail_path = :thumbnail_path,
                github_url = :github_url,
                live_url = :live_url,
                status = :status,
                start_date = :start_date,
                completion_date = :completion_date,
                is_featured = :is_featured,
                is_visible = :is_visible,
                display_order = :display_order
             WHERE id = :id'
        );
        return $stmt->execute([
            'category_id' => (int) $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['title'], $id),
            'short_description' => $data['short_description'],
            'description' => $data['description'],
            'tech_stack' => $data['tech_stack'],
            'thumbnail_path' => $data['thumbnail_path'],
            'github_url' => $data['github_url'] !== '' ? $data['github_url'] : null,
            'live_url' => $data['live_url'] !== '' ? $data['live_url'] : null,
            'status' => $data['status'],
            'start_date' => $data['start_date'] !== '' ? $data['start_date'] : null,
            'completion_date' => $data['completion_date'] !== '' ? $data['completion_date'] : null,
            'is_featured' => (int) $data['is_featured'],
            'is_visible' => (int) $data['is_visible'],
            'display_order' => (int) $data['display_order'],
            'id' => $id,
        ]);
    }

    private function uniqueSlug(string $source, ?int $excludeId = null): string
    {
        $base = slugify($source);
        $slug = $base;
        $i = 2;
        while (true) {
            $sql = 'SELECT COUNT(*) FROM projects WHERE slug = :slug' . ($excludeId ? ' AND id != :id' : '');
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
