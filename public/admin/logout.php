<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../src/Support/autoload.php';

use App\Services\AuthService;

AuthService::logout();

header('Location: /admin/login.php');
exit;

