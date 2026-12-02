<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class AuditLog extends BaseModel
{
    protected string $table = 'audit_logs';

    /** @return array<int, array<string, mixed>> */
    public function recent(int $limit = 10): array
    {
        $limit = max(1, min(50, $limit));
        $stmt = $this->pdo()->query(
            "SELECT l.*, a.username AS admin_username
             FROM audit_logs l
             LEFT JOIN admins a ON a.id = l.admin_id
             ORDER BY l.created_at DESC, l.id DESC
             LIMIT {$limit}"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
