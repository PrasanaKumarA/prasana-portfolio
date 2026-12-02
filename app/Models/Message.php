<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Message extends BaseModel
{
    protected string $table = 'messages';

    public function create(array $data): int
    {
        $stmt = $this->pdo()->prepare(
            'INSERT INTO messages (sender_name, sender_email, subject, message_body, ip_address, user_agent, is_read)
             VALUES (:sender_name, :sender_email, :subject, :message_body, :ip_address, :user_agent, 0)'
        );
        $stmt->execute([
            'sender_name' => $data['sender_name'],
            'sender_email' => $data['sender_email'],
            'subject' => $data['subject'],
            'message_body' => $data['message_body'],
            'ip_address' => $data['ip_address'] ?? null,
            'user_agent' => $data['user_agent'] ?? null,
        ]);
        return (int) $this->pdo()->lastInsertId();
    }

    public function countUnread(): int
    {
        return (int) $this->pdo()->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
    }

    /** @return array<int, array<string, mixed>> */
    public function latest(int $limit = 5): array
    {
        $limit = max(1, min(20, $limit));
        $stmt = $this->pdo()->query("SELECT * FROM messages ORDER BY created_at DESC, id DESC LIMIT {$limit}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function paginateList(string $search, string $status, string $sort, string $dir, int $page, int $perPage = 12): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(t.sender_name LIKE :q1 OR t.sender_email LIKE :q2 OR t.subject LIKE :q3 OR t.message_body LIKE :q4)';
            $params['q1'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
            $params['q3'] = '%' . $search . '%';
            $params['q4'] = '%' . $search . '%';
        }
        if ($status === 'unread') {
            $where[] = 't.is_read = 0';
        } elseif ($status === 'read') {
            $where[] = 't.is_read = 1';
        }

        return $this->runPaginatedQuery(
            'FROM messages t',
            $where,
            $params,
            [
                'created_at' => 't.created_at',
                'sender_name' => 't.sender_name',
                'subject' => 't.subject',
                'status' => 't.is_read',
            ],
            'created_at',
            $sort,
            $dir !== '' ? $dir : 'DESC',
            $page,
            $perPage
        );
    }

    public function markRead(int $id): bool
    {
        $stmt = $this->pdo()->prepare('UPDATE messages SET is_read = 1, read_at = COALESCE(read_at, NOW()) WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function markUnread(int $id): bool
    {
        $stmt = $this->pdo()->prepare('UPDATE messages SET is_read = 0, read_at = NULL WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
