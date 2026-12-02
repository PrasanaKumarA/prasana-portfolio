<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class SiteSetting extends BaseModel
{
    protected string $table = 'site_settings';

    /** @return array<string, string> */
    public function allKeyed(): array
    {
        $stmt = $this->pdo()->query('SELECT setting_key, setting_value FROM site_settings');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        $result = [];
        foreach ($rows as $row) {
            $result[(string) $row['setting_key']] = (string) ($row['setting_value'] ?? '');
        }
        return $result;
    }

    public function upsertMany(array $pairs, string $group = 'general'): void
    {
        $stmt = $this->pdo()->prepare(
            'INSERT INTO site_settings (setting_key, setting_value, setting_group)
             VALUES (:k, :v, :g)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = CURRENT_TIMESTAMP'
        );

        foreach ($pairs as $key => $value) {
            $stmt->execute([
                'k' => (string) $key,
                'v' => (string) $value,
                'g' => $group,
            ]);
        }
    }
}
