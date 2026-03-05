<?php

declare(strict_types=1);

namespace App\Core;

final class Response
{
    /** @param array<string, mixed> $body */
    public static function json(array $body, int $status = 200, array $meta = []): array
    {
        return [
            'status' => $status,
            'body' => [
                'success' => true,
                'data' => $body,
                'error' => null,
                'meta' => array_merge([
                    'timestamp' => gmdate('c'),
                    'api_version' => 'v1',
                ], $meta),
            ],
        ];
    }

    /** @param array<string, mixed> $extra */
    public static function error(string $messageKey, string $lang, int $status = 400, array $extra = []): array
    {
        return [
            'status' => $status,
            'body' => [
                'success' => false,
                'data' => null,
                'error' => array_merge([
                    'code' => $messageKey,
                    'message' => Translator::message($messageKey, $lang),
                ], $extra),
                'meta' => [
                    'timestamp' => gmdate('c'),
                    'api_version' => 'v1',
                ],
            ],
        ];
    }
}
