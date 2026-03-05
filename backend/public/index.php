<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\FeedController;
use App\Controllers\RequestController;
use App\Controllers\ServiceController;
use App\Controllers\UserController;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

header('Content-Type: application/json; charset=utf-8');

spl_autoload_register(static function ($class): void {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/../app/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($path)) {
        require_once $path;
    }
});

$config = require __DIR__ . '/../config.php';
$request = new Request();
$router = new Router();

$router->get('/', static function () {
    return Response::json([
        'status' => 'ok',
        'message' => 'KSK API entrypoint',
    ]);
});

$router->get('/api/health', static function () {
    return Response::json([
        'status' => 'ok',
    ]);
});

$router->post('/api/auth/login', static function ($request) use ($config) {
    $controller = new AuthController($config, $request);
    return $controller->login();
});

$router->get('/api/user/profile', static function ($request) use ($config) {
    $controller = new UserController($config, $request);
    return $controller->profile();
});

$router->get('/api/services', static function ($request) use ($config) {
    $controller = new ServiceController($config, $request);
    return $controller->index();
});

$router->get('/api/services/{id}', static function ($request, $params) use ($config) {
    $controller = new ServiceController($config, $request);
    return $controller->show((int) $params['id']);
});

$router->post('/api/services', static function ($request) use ($config) {
    $controller = new ServiceController($config, $request);
    return $controller->store();
});

$router->put('/api/services/{id}', static function ($request, $params) use ($config) {
    $controller = new ServiceController($config, $request);
    return $controller->update((int) $params['id']);
});

$router->delete('/api/services/{id}', static function ($request, $params) use ($config) {
    $controller = new ServiceController($config, $request);
    return $controller->destroy((int) $params['id']);
});

$router->get('/api/requests', static function ($request) use ($config) {
    $controller = new RequestController($config, $request);
    return $controller->index();
});

$router->get('/api/requests/{id}', static function ($request, $params) use ($config) {
    $controller = new RequestController($config, $request);
    return $controller->show((int) $params['id']);
});

$router->post('/api/requests', static function ($request) use ($config) {
    $controller = new RequestController($config, $request);
    return $controller->store();
});

$router->put('/api/requests/{id}', static function ($request, $params) use ($config) {
    $controller = new RequestController($config, $request);
    return $controller->update((int) $params['id']);
});

$router->delete('/api/requests/{id}', static function ($request, $params) use ($config) {
    $controller = new RequestController($config, $request);
    return $controller->destroy((int) $params['id']);
});

$router->get('/api/feed', static function ($request) use ($config) {
    $controller = new FeedController($config, $request);
    return $controller->index();
});

$router->get('/api/admin/users', static function ($request) use ($config) {
    $controller = new AdminController($config, $request);
    return $controller->users();
});

$router->post('/api/admin/announcements', static function ($request) use ($config) {
    $controller = new AdminController($config, $request);
    return $controller->createAnnouncement();
});

try {
    $result = $router->dispatch($request->method(), $request->uri(), $request);

    $status = isset($result['status']) ? (int) $result['status'] : 200;
    $body = isset($result['body']) && is_array($result['body']) ? $result['body'] : [
        'success' => true,
        'data' => $result,
        'error' => null,
        'meta' => [
            'timestamp' => gmdate('c'),
            'api_version' => 'v1',
        ],
    ];

    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'data' => null,
        'error' => [
            'code' => 'internal_error',
            'message' => 'Internal Server Error',
            'details' => $e->getMessage(),
        ],
        'meta' => [
            'timestamp' => gmdate('c'),
            'api_version' => 'v1',
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
