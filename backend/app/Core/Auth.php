<?php

declare(strict_types=1);

namespace App\Core;

final class Auth
{
    /** @return array<string, mixed>|null */
    public static function userFromRequest(Request $request, array $config): ?array
    {
        $token = $request->bearerToken();
        if ($token === null) {
            return null;
        }

        $jwt = new Jwt($config['jwt']);
        return $jwt->validate($token);
    }

    public static function hasRole(?array $user, array $roles): bool
    {
        if ($user === null || !isset($user['role'])) {
            return false;
        }

        return in_array((string) $user['role'], $roles, true);
    }
}