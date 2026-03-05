<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Models\ServiceModel;

final class ServiceController extends BaseController
{
    public function index(): array
    {
        $services = new ServiceModel($this->config);
        return Response::json([
            'items' => $services->all($this->lang),
        ]);
    }

    public function show(int $id): array
    {
        $services = new ServiceModel($this->config);
        $item = $services->find($id);

        if ($item === null) {
            return Response::error('not_found', $this->lang, 404);
        }

        return Response::json(['item' => $item]);
    }

    public function store(): array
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
        $validationError = $this->validatePayload($payload);
        if ($validationError !== null) {
            return $validationError;
        }

        $services = new ServiceModel($this->config);
        $id = $services->create($payload);

        return Response::json(['id' => $id], 201);
    }

    public function update(int $id): array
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
        $validationError = $this->validatePayload($payload);
        if ($validationError !== null) {
            return $validationError;
        }

        $services = new ServiceModel($this->config);
        $existing = $services->find($id);
        if ($existing === null) {
            return Response::error('not_found', $this->lang, 404);
        }

        $services->update($id, $payload);
        return Response::json(['updated' => true]);
    }

    public function destroy(int $id): array
    {
        $auth = $this->requireAuth();
        if (isset($auth['status'])) {
            return $auth;
        }

        $forbidden = $this->requireRole($auth, ['admin']);
        if ($forbidden !== null) {
            return $forbidden;
        }

        $services = new ServiceModel($this->config);
        $existing = $services->find($id);
        if ($existing === null) {
            return Response::error('not_found', $this->lang, 404);
        }

        $services->delete($id);
        return Response::json(['deleted' => true]);
    }

    private function validatePayload(array $payload): ?array
    {
        $required = ['title_ru', 'title_kz', 'title_en', 'price'];
        foreach ($required as $field) {
            if (!isset($payload[$field]) || trim((string) $payload[$field]) === '') {
                return Response::error('validation_failed', $this->lang, 422, ['field' => $field]);
            }
        }

        if (!is_numeric($payload['price'])) {
            return Response::error('validation_failed', $this->lang, 422, ['field' => 'price']);
        }

        return null;
    }
}