<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../src/Support/autoload.php';
require_once __DIR__ . '/../../src/Support/csrf.php';

use App\Database\Connection;
use App\Repositories\MenuRepository;
use App\Services\AuthService;
use App\Services\MenuImageUploadService;

AuthService::requireAdmin();

if (!verify_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
    $_SESSION['flash_error'] = 'Security check failed. Please refresh and try again.';
    header('Location: /admin/menu.php');
    exit;
}

$repository = new MenuRepository(Connection::get());
$uploadService = new MenuImageUploadService(dirname(__DIR__));
$action = (string) ($_POST['action'] ?? '');

try {
    if ($action === 'create' || $action === 'update') {
        $price = number_format(max(0, (float) ($_POST['price'] ?? 0)), 2, '.', '');
        $data = [
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'price' => $price,
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
            'image_path' => null,
        ];

        if ($data['category_id'] <= 0 || $data['name'] === '') {
            throw new InvalidArgumentException('Menu item name and category are required.');
        }

        $data['image_path'] = $uploadService->store($_FILES['image'] ?? null, $data['name']);

        if ($action === 'create') {
            $repository->createItem($data);
        } else {
            $repository->updateItem((int) ($_POST['id'] ?? 0), $data);
        }
    }

    if ($action === 'deactivate' || $action === 'activate') {
        $repository->setActive((int) ($_POST['id'] ?? 0), $action === 'activate');
    }
} catch (Throwable $exception) {
    $_SESSION['flash_error'] = 'Unable to save menu item.';
}

header('Location: /admin/menu.php');
exit;
