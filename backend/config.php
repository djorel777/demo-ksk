<?php

declare(strict_types=1);

return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'ksk_db',
        'user' => 'root',
        'pass' => 'root',
        'charset' => 'utf8mb4',
    ],
    'jwt' => [
        'secret' => 'change_this_to_a_long_random_secret',
        'ttl' => 3600,
        'algo' => 'HS256',
    ],
];