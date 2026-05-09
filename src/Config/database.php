<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/Support/env.php';

load_env(dirname(__DIR__, 2) . '/.env');

return [
    'host' => env_value('DB_HOST', '127.0.0.1'),
    'port' => env_value('DB_PORT', '3306'),
    'database' => env_value('DB_NAME', 'esc_food_hub'),
    'username' => env_value('DB_USER', 'root'),
    'password' => env_value('DB_PASS', ''),
    'charset' => 'utf8mb4',
];

