<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Experience extends BaseModel
{
    protected string $table = 'experiences';

    /** @return array<int, array<string, mixed>> */
    public function allVisible(): array
    {
        $stmt = $this->pdo()->query(
            'SELECT * FROM experiences WHERE is_visible = 1 ORDER BY display_order ASC, start_date DESC, id DESC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function paginateList(string $search, string $status, string $sort, string $dir, int $page, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(t.organization LIKE :q1 OR t.role LIKE :q2 OR t.summary LIKE :q3)';
            $params['q1'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
            $params['q3'] = '%' . $search . '%';
        }
        if ($status === 'visible') {
            $where[] = 't.is_visible = 1';
        } elseif ($status === 'hidden') {
            $where[] = 't.is_visible = 0';
        } elseif ($status === 'current') {
            $where[] = 't.is_current = 1';
        }

        return $this->runPaginatedQuery(
            'FROM experiences t',
            $where,
            $params,
            [
                'order' => 't.display_order',
                'start_date' => 't.start_date',
                'organization' => 't.organization',
                'role' => 't.role',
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
            'INSERT INTO experiences (organization, role, location, employment_type, start_date, end_date, is_current, summary, responsibilities, display_order, is_visible)
             VALUES (:organization, :role, :location, :employment_type, :start_date, :end_date, :is_current, :summary, :responsibilities, :display_order, :is_visible)'
        );
        $stmt->execute([
            'organization' => $data['organization'],
            'role' => $data['role'],
            'location' => $data['location'],
            'employment_type' => $data['employment_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] !== '' ? $data['end_date'] : null,
            'is_current' => (int) $data['is_current'],
            'summary' => $data['summary'],
            'responsibilities' => $data['responsibilities'],
            'display_order' => (int) $data['display_order'],
            'is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->pdo()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo()->prepare(
            'UPDATE experiences
             SET organization = :organization, role = :role, location = :location, employment_type = :employment_type,
                 start_date = :start_date, end_date = :end_date, is_current = :is_current,
                 summary = :summary, responsibilities = :responsibilities, display_order = :display_order, is_visible = :is_visible
             WHERE id = :id'
        );
        return $stmt->execute([
            'organization' => $data['organization'],
            'role' => $data['role'],
            'location' => $data['location'],
            'employment_type' => $data['employment_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] !== '' ? $data['end_date'] : null,
            'is_current' => (int) $data['is_current'],
            'summary' => $data['summary'],
            'responsibilities' => $data['responsibilities'],
            'display_order' => (int) $data['display_order'],
            'is_visible' => (int) $data['is_visible'],
            'id' => $id,
        ]);
    }
}
