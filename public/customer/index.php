<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Support/autoload.php';
require_once __DIR__ . '/../../src/Support/response.php';

use App\Database\Connection;
use App\Repositories\MenuRepository;

$pcCode = strtoupper(trim((string) ($_GET['station'] ?? 'PC-01')));
$menuRepository = new MenuRepository(Connection::get());
$categories = $menuRepository->groupedActiveMenu();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ESC Food Hub - Customer Menu</title>
    <link rel="stylesheet" href="/assets/app.css">
    <script src="/assets/customer.js" defer></script>
</head>
<body>
    <main class="page-shell">
        <header class="topbar customer-hero">
            <div>
                <p class="eyebrow">Customer Ordering</p>
                <h1>ESC Food Hub</h1>
                <p class="header-copy">Order snacks and drinks without leaving your station. Your food bill is added to your PC session.</p>
            </div>
            <div class="station-stack">
                <span class="station-pill"><?= e($pcCode) ?></span>
                <span class="billing-mini">Session billing</span>
            </div>
        </header>

        <form class="layout-grid" method="post" action="/customer/create-order.php">
            <input type="hidden" name="pc_code" value="<?= e($pcCode) ?>">

            <section class="menu-panel">
                <?php foreach ($categories as $category): ?>
                    <div class="section-block">
                        <h2><?= e((string) $category['name']) ?></h2>
                        <div class="menu-grid">
                            <?php foreach ($category['items'] as $item): ?>
                                <?php $available = (int) $item['is_available'] === 1; ?>
                                <article class="menu-card <?= $available ? '' : 'is-disabled' ?>">
                                    <?php if (!empty($item['image_path'])): ?>
                                        <img class="menu-image" src="<?= e((string) $item['image_path']) ?>" alt="<?= e((string) $item['name']) ?>">
                                    <?php endif; ?>
                                    <div class="menu-card-body">
                                        <h3><?= e((string) $item['name']) ?></h3>
                                        <p><?= e((string) ($item['description'] ?? '')) ?></p>
                                    </div>
                                    <div class="menu-card-footer">
                                        <strong>PHP <?= e(number_format((float) $item['price'], 2)) ?></strong>
                                        <?php if ($available): ?>
                                            <div class="quantity-stepper" data-stepper>
                                                <input
                                                    type="hidden"
                                                    name="quantities[<?= (int) $item['id'] ?>]"
                                                    value="0"
                                                    data-menu-name="<?= e((string) $item['name']) ?>"
                                                    data-menu-price="<?= e((string) $item['price']) ?>"
                                                    data-menu-quantity
                                                >
                                                <button class="quantity-button minus-button is-hidden" type="button" data-quantity-minus aria-label="Remove one <?= e((string) $item['name']) ?>">-</button>
                                                <span class="quantity-count" data-quantity-count aria-live="polite">0</span>
                                                <button class="quantity-button plus-button" type="button" data-quantity-plus aria-label="Add one <?= e((string) $item['name']) ?>">+</button>
                                            </div>
                                        <?php else: ?>
                                            <span class="status-badge muted">Unavailable</span>
                                        <?php endif; ?>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>

            <aside class="order-panel">
                <h2>Order Details</h2>
                <div class="billing-note">
                    <strong>Added to PC time bill</strong>
                    <span>No separate payment selection is needed. Staff will include this order in your session total.</span>
                </div>
                <div class="live-summary" aria-live="polite">
                    <div id="order-summary-items" class="summary-empty">No items selected yet.</div>
                    <div class="total-row compact">
                        <span>Current total</span>
                        <strong id="order-summary-total">PHP 0.00</strong>
                    </div>
                </div>
                <label>
                    Notes
                    <textarea name="notes" rows="4" placeholder="Example: no onions, extra sauce"></textarea>
                </label>
                <div class="order-actions">
                    <button type="button" class="clear-order-button" data-clear-order>Clear Order</button>
                    <button type="submit">Submit Order</button>
                </div>
                <p class="help-text">Your order will be sent to staff and delivered to <?= e($pcCode) ?>.</p>
            </aside>
        </form>
    </main>
</body>
</html>
