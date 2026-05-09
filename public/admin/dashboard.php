<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../src/Support/autoload.php';
require_once __DIR__ . '/../../src/Support/response.php';
require_once __DIR__ . '/../../src/Support/csrf.php';

use App\Database\Connection;
use App\Repositories\OrderRepository;
use App\Services\AuthService;

AuthService::requireAdmin();

$orders = (new OrderRepository(Connection::get()))->activeOrders();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - ESC Food Hub</title>
    <link rel="stylesheet" href="/assets/app.css">
    <script src="/assets/admin.js" defer></script>
</head>
<body>
    <main class="page-shell">
        <header class="topbar admin-hero">
            <div>
                <p class="eyebrow">Staff Dashboard</p>
                <h1>Active Orders</h1>
                <p class="header-copy">Track current orders by PC station and move each request through preparation and delivery.</p>
            </div>
            <div class="topbar-actions">
                <a class="button-link secondary" href="/admin/menu.php">Menu</a>
                <a class="button-link secondary" href="/admin/logout.php">Log out</a>
            </div>
        </header>

        <?php if ($orders === []): ?>
            <section class="empty-state">
                <h2>No active orders</h2>
                <p>New orders will appear here when customers submit from their PC station.</p>
            </section>
        <?php else: ?>
            <section class="orders-grid">
                <?php foreach ($orders as $order): ?>
                    <article class="order-card">
                        <div class="order-heading">
                            <div>
                                <p class="eyebrow"><?= e((string) $order['pc_code']) ?></p>
                                <h2><?= e((string) $order['order_number']) ?></h2>
                            </div>
                            <span class="status-badge"><?= e(ucfirst((string) $order['status'])) ?></span>
                        </div>
                        <div class="summary-list">
                            <?php foreach ($order['items'] as $item): ?>
                                <div>
                                    <span><?= e((string) $item['item_name_snapshot']) ?> x <?= (int) $item['quantity'] ?></span>
                                    <strong>PHP <?= e(number_format((float) $item['subtotal'], 2)) ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="total-row">
                            <span>PC time bill</span>
                            <strong>PHP <?= e(number_format((float) $order['total_amount'], 2)) ?></strong>
                        </div>
                        <?php if ((string) $order['notes'] !== ''): ?>
                            <p class="note">Note: <?= e((string) $order['notes']) ?></p>
                        <?php endif; ?>
                        <form class="status-actions" method="post" action="/admin/update-order-status.php">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                            <button name="status" value="preparing" type="submit">Preparing</button>
                            <button name="status" value="ready" type="submit">Ready</button>
                            <button name="status" value="delivered" type="submit">Delivered</button>
                            <button name="status" value="cancelled" type="submit" class="danger">Cancel</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
