<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class ProjectImage extends BaseModel
{
    protected string $table = 'project_images';

    /** @return array<int, array<string, mixed>> */
    public function forProject(int $projectId): array
    {
        $stmt = $this->pdo()->prepare(
            'SELECT * FROM project_images WHERE project_id = :pid ORDER BY display_order ASC, id ASC'
        );
        $stmt->execute(['pid' => $projectId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function addImage(int $projectId, string $imagePath, ?string $caption = null, int $order = 0): int
    {
        $stmt = $this->pdo()->prepare(
            'INSERT INTO project_images (project_id, image_path, caption, display_order)
             VALUES (:pid, :path, :caption, :order)'
        );
        $stmt->execute([
            'pid' => $projectId,
            'path' => $imagePath,
            'caption' => $caption,
            'order' => $order,
        ]);
        return (int) $this->pdo()->lastInsertId();
    }
}
