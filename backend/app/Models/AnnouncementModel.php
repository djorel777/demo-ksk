<?php

declare(strict_types=1);

namespace App\Models;

final class AnnouncementModel extends BaseModel
{
    /** @return array<int, array<string, mixed>> */
    public function latest(int $limit = 50, string $lang = 'ru'): array
    {
        $limit = $limit > 0 ? $limit : 50;
        $limit = $limit > 100 ? 100 : $limit;

        $sql = 'SELECT a.id, a.author_id, a.type, a.title, a.content, a.created_at, u.full_name AS author_name
                FROM announcements a
                INNER JOIN users u ON u.id = a.author_id
                ORDER BY a.created_at DESC
                LIMIT ' . (int) $limit;

        $rows = $this->db->query($sql)->fetchAll();
        foreach ($rows as &$row) {
            $row['title'] = $this->localizedField((string) $row['title'], $lang);
            $row['content'] = $this->localizedField((string) $row['content'], $lang);
        }

        return $rows;
    }

    public function create(int $authorId, string $type, string $title, string $content): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO announcements (author_id, type, title, content, created_at)
             VALUES (:author_id, :type, :title, :content, NOW())'
        );
        $stmt->execute([
            'author_id' => $authorId,
            'type' => $type,
            'title' => $title,
            'content' => $content,
        ]);

        return (int) $this->db->lastInsertId();
    }

    private function localizedField(string $raw, string $lang): string
    {
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return $raw;
        }

        if (isset($decoded[$lang]) && is_string($decoded[$lang]) && trim($decoded[$lang]) !== '') {
            return $decoded[$lang];
        }

        if (isset($decoded['ru']) && is_string($decoded['ru'])) {
            return $decoded['ru'];
        }

        foreach ($decoded as $value) {
            if (is_string($value) && trim($value) !== '') {
                return $value;
            }
        }

        return '';
    }
}
