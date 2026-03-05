<?php

declare(strict_types=1);

namespace App\Models;

final class RequestModel extends BaseModel
{
    /** @return array<int, array<string, mixed>> */
    public function all(bool $onlyMine = false, int $userId = 0): array
    {
        $where = '';
        $params = [];

        if ($onlyMine) {
            $where = 'WHERE r.user_id = :user_id';
            $params['user_id'] = $userId;
        }

        $sql = "SELECT r.id, r.user_id, r.service_id, r.status, r.comment, r.created_at,
                       u.full_name AS resident_name, u.phone AS resident_phone,
                       s.title_ru, s.title_kz, s.title_en
                FROM requests r
                INNER JOIN users u ON u.id = r.user_id
                INNER JOIN services s ON s.id = r.service_id
                $where
                ORDER BY r.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT id, user_id, service_id, status, comment, created_at FROM requests WHERE id = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $userId, int $serviceId, string $comment = ''): int
    {
        $sql = 'INSERT INTO requests (user_id, service_id, status, comment, created_at)
                VALUES (:user_id, :service_id, :status, :comment, NOW())';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'service_id' => $serviceId,
            'status' => 'new',
            'comment' => $comment,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE requests
                SET service_id = :service_id,
                    status = :status,
                    comment = :comment
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'service_id' => $data['service_id'],
            'status' => $data['status'],
            'comment' => $data['comment'] ?? null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM requests WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}