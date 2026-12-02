<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Request;

final class AuditLogService
{
    public function record(
        string $action,
        string $entityType,
        string|int|null $entityId = null,
        ?string $details = null,
        ?int $adminId = null,
        ?Request $request = null
    ): void {
        try {
            $pdo = Database::connection();
            $stmt = $pdo->prepare(
                'INSERT INTO audit_logs (admin_id, action, entity_type, entity_id, details, ip_address, user_agent)
                 VALUES (:admin_id, :action, :entity_type, :entity_id, :details, :ip_address, :user_agent)'
            );
            $stmt->execute([
                'admin_id' => $adminId,
                'action' => mb_substr($action, 0, 100),
                'entity_type' => mb_substr($entityType, 0, 80),
                'entity_id' => $entityId !== null ? mb_substr((string) $entityId, 0, 64) : null,
                'details' => $details,
                'ip_address' => $request?->clientIp() ?? ($_SERVER['REMOTE_ADDR'] ?? null),
                'user_agent' => $request?->userAgent() ?? ($_SERVER['HTTP_USER_AGENT'] ?? null),
            ]);
        } catch (\Throwable $e) {
            app_log('warning', 'Failed to write audit log', ['action' => $action, 'error' => $e->getMessage()]);
        }
    }
}
