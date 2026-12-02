<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Education extends BaseModel
{
    protected string $table = 'education';

    /** @return array<int, array<string, mixed>> */
    public function allVisible(): array
    {
        $stmt = $this->pdo()->query(
            'SELECT * FROM education WHERE is_visible = 1 ORDER BY display_order ASC, end_year DESC, id DESC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function paginateList(string $search, string $status, string $sort, string $dir, int $page, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(t.qualification LIKE :q1 OR t.institution LIKE :q2 OR t.location LIKE :q3)';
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
            'FROM education t',
            $where,
            $params,
            [
                'order' => 't.display_order',
                'qualification' => 't.qualification',
                'institution' => 't.institution',
                'year' => 't.end_year',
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
            'INSERT INTO education (qualification, institution, location, start_year, end_year, score_label, score_value, description, display_order, is_visible)
             VALUES (:qualification, :institution, :location, :start_year, :end_year, :score_label, :score_value, :description, :display_order, :is_visible)'
        );
        $stmt->execute([
            'qualification' => $data['qualification'],
            'institution' => $data['institution'],
            'location' => $data['location'],
            'start_year' => $data['start_year'] !== '' ? (int) $data['start_year'] : null,
            'end_year' => $data['end_year'] !== '' ? (int) $data['end_year'] : null,
            'score_label' => $data['score_label'],
            'score_value' => $data['score_value'],
            'description' => $data['description'],
            'display_order' => (int) $data['display_order'],
            'is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->pdo()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo()->prepare(
            'UPDATE education SET
                qualification = :qualification,
                institution = :institution,
                location = :location,
                start_year = :start_year,
                end_year = :end_year,
                score_label = :score_label,
                score_value = :score_value,
                description = :description,
                display_order = :display_order,
                is_visible = :is_visible
             WHERE id = :id'
        );
        return $stmt->execute([
            'qualification' => $data['qualification'],
            'institution' => $data['institution'],
            'location' => $data['location'],
            'start_year' => $data['start_year'] !== '' ? (int) $data['start_year'] : null,
            'end_year' => $data['end_year'] !== '' ? (int) $data['end_year'] : null,
            'score_label' => $data['score_label'],
            'score_value' => $data['score_value'],
            'description' => $data['description'],
            'display_order' => (int) $data['display_order'],
            'is_visible' => (int) $data['is_visible'],
            'id' => $id,
        ]);
    }
}
