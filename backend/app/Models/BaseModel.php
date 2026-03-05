<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

abstract class BaseModel
{
    /** @var PDO */
    protected $db;

    public function __construct(array $config)
    {
        $this->db = Database::getInstance($config['db'])->pdo();
    }
}