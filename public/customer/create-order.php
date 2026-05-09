<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Support/autoload.php';

use App\Database\Connection;
use App\Repositories\MenuRepository;
use App\Repositories\OrderRepository;
use App\Repositories\StationRepository;
use App\Services\OrderService;
use App\Validators\OrderValidator;

$quantities = $_POST['quantities'] ?? [];
$items = [];

foreach ($quantities as $menuItemId => $quantity) {
    $quantity = (int) $quantity;

    if ($quantity > 0) {
        $items[] = ['menu_item_id' => (int) $menuItemId, 'quantity' => $quantity];
    }
}

$pdo = Connection::get();
$service = new OrderService(
    new MenuRepository($pdo),
    new StationRepository($pdo),
    new OrderRepository($pdo),
    new OrderValidator()
);

try {
    $order = $service->createCustomerOrder(
        (string) ($_POST['pc_code'] ?? ''),
        $items,
        (string) ($_POST['notes'] ?? '')
    );

    header('Location: /customer/order-status.php?order=' . urlencode((string) $order['order_number']));
    exit;
} catch (InvalidArgumentException $exception) {
    http_response_code(422);
    $message = $exception->getMessage();
} catch (Throwable $exception) {
    http_response_code(500);
    $message = 'Unable to submit order right now. Please call staff for assistance.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Error - ESC Food Hub</title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
    <main class="center-shell">
        <section class="message-panel">
            <p class="eyebrow">Order Not Submitted</p>
            <h1><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></h1>
            <a class="button-link" href="/customer/index.php?station=<?= urlencode((string) ($_POST['pc_code'] ?? 'PC-01')) ?>">Back to menu</a>
        </section>
    </main>
</body>
</html>
