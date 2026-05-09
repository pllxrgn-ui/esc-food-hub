<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../src/Support/autoload.php';
require_once __DIR__ . '/../../src/Support/csrf.php';

use App\Database\Connection;
use App\Repositories\MenuRepository;
use App\Repositories\OrderRepository;
use App\Repositories\StationRepository;
use App\Services\AuthService;
use App\Services\OrderService;
use App\Validators\OrderValidator;

AuthService::requireAdmin();

if (!verify_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
    $_SESSION['flash_error'] = 'Security check failed. Please refresh and try again.';
    header('Location: /admin/dashboard.php');
    exit;
}

$pdo = Connection::get();
$service = new OrderService(
    new MenuRepository($pdo),
    new StationRepository($pdo),
    new OrderRepository($pdo),
    new OrderValidator()
);

try {
    $service->updateStatus((int) ($_POST['order_id'] ?? 0), (string) ($_POST['status'] ?? ''), AuthService::adminId());
} catch (Throwable $exception) {
    $_SESSION['flash_error'] = 'Unable to update order status.';
}

header('Location: /admin/dashboard.php');
exit;
