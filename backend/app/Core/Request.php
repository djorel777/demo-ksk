<?php

declare(strict_types=1);

namespace App\Core;

final class Request
{
    /** @var array<string, string> */
    private $headers = [];

    /** @var array<string, mixed>|null */
    private $jsonCache;

    public function __construct()
    {
        foreach ($_SERVER as $key => $value) {
            if (strpos($key, 'HTTP_') !== 0) {
                continue;
            }

            $name = str_replace('_', '-', substr($key, 5));
            $this->headers[strtolower($name)] = (string) $value;
        }

        if (isset($_SERVER['CONTENT_TYPE'])) {
            $this->headers['content-type'] = (string) $_SERVER['CONTENT_TYPE'];
        }

        if (!isset($this->headers['authorization'])) {
            if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
                $this->headers['authorization'] = (string) $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
            } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
                $this->headers['authorization'] = (string) $_SERVER['HTTP_AUTHORIZATION'];
            }
        }

        if (!isset($this->headers['authorization']) && function_exists('getallheaders')) {
            $all = getallheaders();
            foreach ($all as $name => $value) {
                if (strtolower((string) $name) === 'authorization') {
                    $this->headers['authorization'] = (string) $value;
                    break;
                }
            }
        }
    }

    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function uri(): string
    {
        return $_SERVER['REQUEST_URI'] ?? '/';
    }

    /** @return array<string, mixed> */
    public function query(): array
    {
        return $_GET;
    }

    /** @return array<string, mixed> */
    public function json(): array
    {
        if ($this->jsonCache !== null) {
            return $this->jsonCache;
        }

        $raw = file_get_contents('php://input');
        if ($raw === false || trim($raw) === '') {
            $this->jsonCache = [];
            return $this->jsonCache;
        }

        $decoded = json_decode($raw, true);
        $this->jsonCache = is_array($decoded) ? $decoded : [];
        return $this->jsonCache;
    }

    public function header(string $name): ?string
    {
        $key = strtolower($name);
        return $this->headers[$key] ?? null;
    }

    public function bearerToken(): ?string
    {
        $auth = $this->header('authorization');
        if ($auth === null) {
            return null;
        }

        if (preg_match('/^Bearer\s+(.+)$/i', $auth, $matches) !== 1) {
            return null;
        }

        return trim($matches[1]);
    }

    public function language(): string
    {
        $query = $this->query();
        if (isset($query['lang'])) {
            return Translator::normalizeLang((string) $query['lang']);
        }

        return Translator::normalizeLang($this->header('accept-language') ?? 'ru');
    }
}
