<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/Support/env.php';

load_env(dirname(__DIR__, 2) . '/.env');

return [
    'name' => env_value('APP_NAME', 'ESC Food Hub'),
    'env' => env_value('APP_ENV', 'local'),
    'debug' => filter_var(env_value('APP_DEBUG', true), FILTER_VALIDATE_BOOLEAN),
    'url' => env_value('APP_URL', 'http://localhost:8000'),
];

