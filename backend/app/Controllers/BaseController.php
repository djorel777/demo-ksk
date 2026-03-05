<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;

abstract class BaseController
{
    /** @var array<string, mixed> */
    protected $config;

    /** @var Request */
    protected $request;

    /** @var string */
    protected $lang;

    public function __construct(array $config, Request $request)
    {
        $this->config = $config;
        $this->request = $request;
        $this->lang = $request->language();
    }

    protected function authUser(): ?array
    {
        return Auth::userFromRequest($this->request, $this->config);
    }

    protected function requireAuth(): ?array
    {
        $user = $this->authUser();
        if ($user === null) {
            return Response::error('unauthorized', $this->lang, 401);
        }

        return $user;
    }

    protected function requireRole(array $user, array $roles): ?array
    {
        if (!Auth::hasRole($user, $roles)) {
            return Response::error('forbidden', $this->lang, 403);
        }

        return null;
    }
}