<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, array<int, array<string, mixed>>> */
    private $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'DELETE' => [],
    ];

    public function get(string $path, $handler): void
    {
        $this->register('GET', $path, $handler);
    }

    public function post(string $path, $handler): void
    {
        $this->register('POST', $path, $handler);
    }

    public function put(string $path, $handler): void
    {
        $this->register('PUT', $path, $handler);
    }

    public function delete(string $path, $handler): void
    {
        $this->register('DELETE', $path, $handler);
    }

    public function dispatch(string $method, string $uri, Request $request)
    {
        $path = '/' . trim((string) parse_url($uri, PHP_URL_PATH), '/');
        if ($path === '//') {
            $path = '/';
        }

        if (!isset($this->routes[$method])) {
            return Response::error('route_not_found', $request->language(), 404);
        }

        foreach ($this->routes[$method] as $route) {
            if (preg_match($route['regex'], $path, $matches) !== 1) {
                continue;
            }

            $params = [];
            foreach ($route['params'] as $paramName) {
                $params[$paramName] = $matches[$paramName] ?? null;
            }

            $handler = $route['handler'];
            if (is_callable($handler)) {
                return $handler($request, $params);
            }

            return Response::error('route_not_found', $request->language(), 404);
        }

        return Response::error('route_not_found', $request->language(), 404);
    }

    private function register(string $method, string $path, $handler): void
    {
        $normalized = '/' . trim($path, '/');
        if ($normalized === '//') {
            $normalized = '/';
        }

        $params = [];
        $regex = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function ($matches) use (&$params) {
            $params[] = $matches[1];
            return '(?P<' . $matches[1] . '>[^/]+)';
        }, $normalized);

        $this->routes[$method][] = [
            'path' => $normalized,
            'regex' => '#^' . $regex . '$#',
            'params' => $params,
            'handler' => $handler,
        ];
    }
}