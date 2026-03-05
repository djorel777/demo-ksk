<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Models\RequestModel;

final class RequestController extends BaseController
{
    public function index(): array
    {
        $auth = $this->requireAuth();
        if (isset($auth['status'])) {
            return $auth;
        }

        $requests = new RequestModel($this->config);
        $isStaff = in_array((string) $auth['role'], ['admin', 'master'], true);

        return Response::json([
            'items' => $requests->all(!$isStaff, (int) $auth['sub']),
        ]);
    }

    public function show(int $id): array
    {
        $auth = $this->requireAuth();
        if (isset($auth['status'])) {
            return $auth;
        }

        $requests = new RequestModel($this->config);
        $item = $requests->find($id);
        if ($item === null) {
            return Response::error('not_found', $this->lang, 404);
        }

        $isOwner = (int) $item['user_id'] === (int) $auth['sub'];
        $isStaff = in_array((string) $auth['role'], ['admin', 'master'], true);
        if (!$isOwner && !$isStaff) {
            return Response::error('forbidden', $this->lang, 403);
        }

        return Response::json(['item' => $item]);
    }

    public function store(): array
    {
        $auth = $this->requireAuth();
        if (isset($auth['status'])) {
            return $auth;
        }

        $payload = $this->request->json();
        $serviceId = (int) ($payload['service_id'] ?? 0);
        $comment = trim((string) ($payload['comment'] ?? ''));

        if ($serviceId <= 0) {
            return Response::error('validation_failed', $this->lang, 422, ['field' => 'service_id']);
        }

        $requests = new RequestModel($this->config);
        $id = $requests->create((int) $auth['sub'], $serviceId, $comment);

        return Response::json(['id' => $id], 201);
    }

    public function update(int $id): array
    {
        $auth = $this->requireAuth();
        if (isset($auth['status'])) {
            return $auth;
        }

        $requests = new RequestModel($this->config);
        $current = $requests->find($id);
        if ($current === null) {
            return Response::error('not_found', $this->lang, 404);
        }

        $isOwner = (int) $current['user_id'] === (int) $auth['sub'];
        $isStaff = in_array((string) $auth['role'], ['admin', 'master'], true);
        if (!$isOwner && !$isStaff) {
            return Response::error('forbidden', $this->lang, 403);
        }

        $payload = $this->request->json();
        $serviceId = isset($payload['service_id']) ? (int) $payload['service_id'] : (int) $current['service_id'];
        $status = isset($payload['status']) ? (string) $payload['status'] : (string) $current['status'];
        $comment = array_key_exists('comment', $payload) ? (string) $payload['comment'] : (string) $current['comment'];

        if ($serviceId <= 0 || !in_array($status, ['new', 'assigned', 'in_progress', 'completed'], true)) {
            return Response::error('validation_failed', $this->lang, 422);
        }

        if ($isOwner && !$isStaff && $status !== (string) $current['status']) {
            return Response::error('forbidden', $this->lang, 403);
        }

        $requests->update($id, [
            'service_id' => $serviceId,
            'status' => $status,
            'comment' => $comment,
        ]);

        return Response::json(['updated' => true]);
    }

    public function destroy(int $id): array
    {
        $auth = $this->requireAuth();
        if (isset($auth['status'])) {
            return $auth;
        }

        $requests = new RequestModel($this->config);
        $current = $requests->find($id);
        if ($current === null) {
            return Response::error('not_found', $this->lang, 404);
        }

        $isOwner = (int) $current['user_id'] === (int) $auth['sub'];
        $isStaff = in_array((string) $auth['role'], ['admin', 'master'], true);
        if (!$isOwner && !$isStaff) {
            return Response::error('forbidden', $this->lang, 403);
        }

        $requests->delete($id);
        return Response::json(['deleted' => true]);
    }
}