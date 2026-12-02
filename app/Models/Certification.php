<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Certification extends BaseModel
{
    protected string $table = 'certifications';

    /** @return array<int, array<string, mixed>> */
    public function allVisible(): array
    {
        $stmt = $this->pdo()->query(
            'SELECT * FROM certifications WHERE is_visible = 1 ORDER BY display_order ASC, issue_date DESC, id DESC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function paginateList(string $search, string $status, string $sort, string $dir, int $page, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(t.name LIKE :q1 OR t.issuing_organization LIKE :q2 OR t.credential_id LIKE :q3)';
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
            'FROM certifications t',
            $where,
            $params,
            [
                'order' => 't.display_order',
                'name' => 't.name',
                'org' => 't.issuing_organization',
                'issue_date' => 't.issue_date',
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
            'INSERT INTO certifications (name, issuing_organization, issue_date, expiry_date, does_not_expire, credential_id, verification_url, certificate_file, display_order, is_visible)
             VALUES (:name, :issuing_organization, :issue_date, :expiry_date, :does_not_expire, :credential_id, :verification_url, :certificate_file, :display_order, :is_visible)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'issuing_organization' => $data['issuing_organization'],
            'issue_date' => $data['issue_date'] !== '' ? $data['issue_date'] : null,
            'expiry_date' => ($data['does_not_expire'] || $data['expiry_date'] === '') ? null : $data['expiry_date'],
            'does_not_expire' => (int) $data['does_not_expire'],
            'credential_id' => $data['credential_id'] !== '' ? $data['credential_id'] : null,
            'verification_url' => $data['verification_url'] !== '' ? $data['verification_url'] : null,
            'certificate_file' => $data['certificate_file'],
            'display_order' => (int) $data['display_order'],
            'is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->pdo()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo()->prepare(
            'UPDATE certifications SET
                name = :name,
                issuing_organization = :issuing_organization,
                issue_date = :issue_date,
                expiry_date = :expiry_date,
                does_not_expire = :does_not_expire,
                credential_id = :credential_id,
                verification_url = :verification_url,
                certificate_file = :certificate_file,
                display_order = :display_order,
                is_visible = :is_visible
             WHERE id = :id'
        );
        return $stmt->execute([
            'name' => $data['name'],
            'issuing_organization' => $data['issuing_organization'],
            'issue_date' => $data['issue_date'] !== '' ? $data['issue_date'] : null,
            'expiry_date' => ($data['does_not_expire'] || $data['expiry_date'] === '') ? null : $data['expiry_date'],
            'does_not_expire' => (int) $data['does_not_expire'],
            'credential_id' => $data['credential_id'] !== '' ? $data['credential_id'] : null,
            'verification_url' => $data['verification_url'] !== '' ? $data['verification_url'] : null,
            'certificate_file' => $data['certificate_file'],
            'display_order' => (int) $data['display_order'],
            'is_visible' => (int) $data['is_visible'],
            'id' => $id,
        ]);
    }
}
