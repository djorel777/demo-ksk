<?php

declare(strict_types=1);

namespace App\Models;

final class ServiceModel extends BaseModel
{
    /** @return array<int, array<string, mixed>> */
    public function all(string $lang): array
    {
        $titleField = $this->fieldByLang('title', $lang);
        $descriptionField = $this->fieldByLang('description', $lang);

        $sql = "SELECT id, $titleField AS title, $descriptionField AS description, price, icon_emoji FROM services ORDER BY id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT * FROM services WHERE id = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO services (title_ru, title_kz, title_en, description_ru, description_kz, description_en, price, icon_emoji)
                VALUES (:title_ru, :title_kz, :title_en, :description_ru, :description_kz, :description_en, :price, :icon_emoji)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'title_ru' => $data['title_ru'],
            'title_kz' => $data['title_kz'],
            'title_en' => $data['title_en'],
            'description_ru' => $data['description_ru'] ?? null,
            'description_kz' => $data['description_kz'] ?? null,
            'description_en' => $data['description_en'] ?? null,
            'price' => $data['price'],
            'icon_emoji' => $data['icon_emoji'] ?? null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE services
                SET title_ru = :title_ru,
                    title_kz = :title_kz,
                    title_en = :title_en,
                    description_ru = :description_ru,
                    description_kz = :description_kz,
                    description_en = :description_en,
                    price = :price,
                    icon_emoji = :icon_emoji
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'title_ru' => $data['title_ru'],
            'title_kz' => $data['title_kz'],
            'title_en' => $data['title_en'],
            'description_ru' => $data['description_ru'] ?? null,
            'description_kz' => $data['description_kz'] ?? null,
            'description_en' => $data['description_en'] ?? null,
            'price' => $data['price'],
            'icon_emoji' => $data['icon_emoji'] ?? null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM services WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function fieldByLang(string $prefix, string $lang): string
    {
        if (!in_array($lang, ['ru', 'kz', 'en'], true)) {
            $lang = 'ru';
        }

        return $prefix . '_' . $lang;
    }
}