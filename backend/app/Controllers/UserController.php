<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Models\UserModel;

final class UserController extends BaseController
{
    public function profile(): array
    {
        $auth = $this->requireAuth();
        if (isset($auth['status'])) {
            return $auth;
        }

        $userId = (int) ($auth['sub'] ?? 0);
        if ($userId <= 0) {
            return Response::error('unauthorized', $this->lang, 401);
        }

        $users = new UserModel($this->config);
        $profile = $users->profileWithApartment($userId);

        if ($profile === null) {
            return Response::error('not_found', $this->lang, 404);
        }

        return Response::json([
            'user' => [
                'id' => (int) $profile['id'],
                'phone' => (string) $profile['phone'],
                'full_name' => (string) $profile['full_name'],
                'role' => (string) $profile['role'],
                'lang' => (string) $profile['lang'],
                'created_at' => (string) $profile['created_at'],
            ],
            'apartment' => $profile['apartment_id'] === null ? null : [
                'id' => (int) $profile['apartment_id'],
                'block' => (string) $profile['block'],
                'floor' => (int) $profile['floor'],
                'apartment_number' => (string) $profile['apartment_number'],
            ],
        ]);
    }
}