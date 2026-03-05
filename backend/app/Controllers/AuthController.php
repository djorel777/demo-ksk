<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Jwt;
use App\Core\Response;
use App\Models\UserModel;

final class AuthController extends BaseController
{
    public function login(): array
    {
        $payload = $this->request->json();
        $phone = trim((string) ($payload['phone'] ?? ''));
        $password = (string) ($payload['password'] ?? '');

        if ($phone === '' || $password === '') {
            return Response::error('validation_failed', $this->lang, 422, [
                'fields' => ['phone', 'password'],
            ]);
        }

        $users = new UserModel($this->config);
        $user = $users->findByPhone($phone);

        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            return Response::error('invalid_credentials', $this->lang, 401);
        }

        $jwt = new Jwt($this->config['jwt']);
        $token = $jwt->generate([
            'sub' => (int) $user['id'],
            'phone' => (string) $user['phone'],
            'role' => (string) $user['role'],
            'lang' => (string) $user['lang'],
        ]);

        return Response::json([
            'token' => $token,
            'user' => [
                'id' => (int) $user['id'],
                'phone' => (string) $user['phone'],
                'full_name' => (string) $user['full_name'],
                'role' => (string) $user['role'],
                'lang' => (string) $user['lang'],
            ],
        ]);
    }
}