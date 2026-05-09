<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Support/autoload.php';
require_once __DIR__ . '/../../src/Support/response.php';

use App\Database\Connection;
use App\Repositories\OrderRepository;

$orderNumber = (string) ($_GET['order'] ?? '');
$repository = new OrderRepository(Connection::get());
$order = $orderNumber !== '' ? $repository->findByOrderNumber($orderNumber) : null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="8">
    <title>Order Status - ESC Food Hub</title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
    <main class="center-shell">
        <section class="message-panel wide">
            <?php if ($order === null): ?>
                <p class="eyebrow">Order Status</p>
                <h1>Order was not found.</h1>
                <a class="button-link" href="/customer/index.php?station=PC-01">Back to menu</a>
            <?php else: ?>
                <p class="eyebrow">Order <?= e((string) $order['order_number']) ?></p>
                <h1>Status: <?= e(ucfirst((string) $order['status'])) ?></h1>
                <p class="help-text">Station: <?= e((string) $order['pc_code']) ?> | Billing: Added to PC time bill</p>
                <div class="summary-list">
                    <?php foreach ($order['items'] as $item): ?>
                        <div>
                            <span><?= e((string) $item['item_name_snapshot']) ?> x <?= (int) $item['quantity'] ?></span>
                            <strong>PHP <?= e(number_format((float) $item['subtotal'], 2)) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="total-row">
                    <span>Total</span>
                    <strong>PHP <?= e(number_format((float) $order['total_amount'], 2)) ?></strong>
                </div>
                <?php if ((string) $order['status'] === 'delivered'): ?>
                    <div class="status-actions-row">
                        <a class="button-link" href="/customer/index.php?station=<?= urlencode((string) $order['pc_code']) ?>">Order Again</a>
                    </div>
                <?php else: ?>
                    <p class="help-text">This page refreshes automatically for status updates.</p>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
