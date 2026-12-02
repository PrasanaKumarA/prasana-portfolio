<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Admin extends BaseModel
{
    protected string $table = 'admins';

    public function findSafe(int $id): ?array
    {
        $stmt = $this->pdo()->prepare(
            'SELECT id, name, username, email, is_active, last_login_at, created_at, updated_at
             FROM admins WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return is_array($row) ? $row : null;
    }

    public function existsUsernameOrEmail(string $username, string $email, int $excludeId): bool
    {
        $stmt = $this->pdo()->prepare(
            'SELECT COUNT(*) FROM admins WHERE (username = :u OR email = :e) AND id != :id'
        );
        $stmt->execute([
            'u' => trim($username),
            'e' => strtolower(trim($email)),
            'id' => $excludeId,
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function updateProfile(int $id, string $name, string $username, string $email): bool
    {
        $stmt = $this->pdo()->prepare(
            'UPDATE admins SET name = :name, username = :username, email = :email WHERE id = :id'
        );
        return $stmt->execute([
            'name' => trim($name),
            'username' => trim($username),
            'email' => strtolower(trim($email)),
            'id' => $id,
        ]);
    }
}
