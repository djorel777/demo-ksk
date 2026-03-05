<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Models\AnnouncementModel;
use App\Models\UserModel;

final class AdminController extends BaseController
{
    public function users(): array
    {
        $auth = $this->requireAuth();
        if (isset($auth['status'])) {
            return $auth;
        }

        $forbidden = $this->requireRole($auth, ['admin']);
        if ($forbidden !== null) {
            return $forbidden;
        }

        $query = $this->request->query();
        $search = isset($query['search']) ? (string) $query['search'] : '';

        $users = new UserModel($this->config);
        return Response::json([
            'items' => $users->all($search),
        ]);
    }

    public function createAnnouncement(): array
    {
        $auth = $this->requireAuth();
        if (isset($auth['status'])) {
            return $auth;
        }

        $forbidden = $this->requireRole($auth, ['admin']);
        if ($forbidden !== null) {
            return $forbidden;
        }

        $payload = $this->request->json();
        $type = trim((string) ($payload['type'] ?? ''));
        $titleRu = trim((string) ($payload['title_ru'] ?? ''));
        $titleKz = trim((string) ($payload['title_kz'] ?? ''));
        $titleEn = trim((string) ($payload['title_en'] ?? ''));
        $contentRu = trim((string) ($payload['content_ru'] ?? ''));
        $contentKz = trim((string) ($payload['content_kz'] ?? ''));
        $contentEn = trim((string) ($payload['content_en'] ?? ''));

        if (!in_array($type, ['news', 'marketplace', 'alert'], true)) {
            return Response::error('validation_failed', $this->lang, 422, ['field' => 'type']);
        }
        if ($titleRu === '' || $titleKz === '' || $titleEn === '') {
            return Response::error('validation_failed', $this->lang, 422, ['field' => 'title_*']);
        }
        if ($contentRu === '' || $contentKz === '' || $contentEn === '') {
            return Response::error('validation_failed', $this->lang, 422, ['field' => 'content_*']);
        }

        $announcements = new AnnouncementModel($this->config);
        $id = $announcements->create(
            (int) $auth['sub'],
            $type,
            (string) json_encode(['ru' => $titleRu, 'kz' => $titleKz, 'en' => $titleEn], JSON_UNESCAPED_UNICODE),
            (string) json_encode(['ru' => $contentRu, 'kz' => $contentKz, 'en' => $contentEn], JSON_UNESCAPED_UNICODE)
        );

        return Response::json(['id' => $id], 201);
    }
}
