<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class SocialLink extends BaseModel
{
    protected string $table = 'social_links';

    /** @return array<int, array<string, mixed>> */
    public function allVisible(): array
    {
        $stmt = $this->pdo()->query(
            'SELECT * FROM social_links WHERE is_visible = 1 ORDER BY display_order ASC, id ASC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function paginateList(string $search, string $status, string $sort, string $dir, int $page, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(t.platform LIKE :q1 OR t.label LIKE :q2 OR t.url LIKE :q3)';
            $params['q1'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
            $params['q3'] = '%' . $search . '%';
        }
        if ($status === 'visible') {
            $where[] = 't.is_visible = 1';
        } elseif ($status === 'hidden') {
            $where[] = 't.is_visible = 0';
        }

        return $this->runPaginatedQuery(
            'FROM social_links t',
            $where,
            $params,
            [
                'order' => 't.display_order',
                'platform' => 't.platform',
                'label' => 't.label',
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
            'INSERT INTO social_links (platform, label, url, icon, display_order, is_visible)
             VALUES (:platform, :label, :url, :icon, :display_order, :is_visible)'
        );
        $stmt->execute([
            'platform' => $data['platform'],
            'label' => $data['label'],
            'url' => $data['url'],
            'icon' => $data['icon'],
            'display_order' => (int) $data['display_order'],
            'is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->pdo()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo()->prepare(
            'UPDATE social_links
             SET platform = :platform, label = :label, url = :url, icon = :icon, display_order = :display_order, is_visible = :is_visible
             WHERE id = :id'
        );
        return $stmt->execute([
            'platform' => $data['platform'],
            'label' => $data['label'],
            'url' => $data['url'],
            'icon' => $data['icon'],
            'display_order' => (int) $data['display_order'],
            'is_visible' => (int) $data['is_visible'],
            'id' => $id,
        ]);
    }
}
