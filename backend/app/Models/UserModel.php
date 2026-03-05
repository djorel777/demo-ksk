<?php

declare(strict_types=1);

namespace App\Models;

final class UserModel extends BaseModel
{
    public function findByPhone(string $phone): ?array
    {
        $sql = 'SELECT id, phone, password_hash, full_name, role, lang, created_at FROM users WHERE phone = :phone LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['phone' => $phone]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function profileWithApartment(int $id): ?array
    {
        $sql = 'SELECT u.id, u.phone, u.full_name, u.role, u.lang, u.created_at,
                       a.id AS apartment_id, a.block, a.floor, a.apartment_number
                FROM users u
                LEFT JOIN apartments a ON a.user_id = u.id
                WHERE u.id = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** @return array<int, array<string, mixed>> */
    public function all(string $search = ''): array
    {
        $search = trim($search);
        if ($search === '') {
            $sql = 'SELECT u.id, u.phone, u.full_name, u.role, u.lang, u.created_at,
                           a.block, a.floor, a.apartment_number
                    FROM users u
                    LEFT JOIN apartments a ON a.user_id = u.id
                    ORDER BY u.id DESC';
            return $this->db->query($sql)->fetchAll();
        }

        $sql = 'SELECT u.id, u.phone, u.full_name, u.role, u.lang, u.created_at,
                       a.block, a.floor, a.apartment_number
                FROM users u
                LEFT JOIN apartments a ON a.user_id = u.id
                WHERE u.phone LIKE :q
                   OR a.apartment_number LIKE :q
                GROUP BY u.id, a.block, a.floor, a.apartment_number
                ORDER BY u.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['q' => '%' . $search . '%']);
        return $stmt->fetchAll();
    }
}
