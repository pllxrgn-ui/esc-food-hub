<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../src/Support/autoload.php';
require_once __DIR__ . '/../../src/Support/response.php';
require_once __DIR__ . '/../../src/Support/csrf.php';

use App\Database\Connection;
use App\Repositories\MenuRepository;
use App\Services\AuthService;

AuthService::requireAdmin();

$repository = new MenuRepository(Connection::get());
$categories = $repository->categories();
$items = $repository->adminItems();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu Management - ESC Food Hub</title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
    <main class="page-shell">
        <header class="topbar admin-hero">
            <div>
                <p class="eyebrow">Admin</p>
                <h1>Menu Management</h1>
                <p class="header-copy">Keep food listings fresh, upload item photos, and control what customers see from their station.</p>
            </div>
            <div class="topbar-actions">
                <a class="button-link secondary" href="/admin/dashboard.php">Orders</a>
                <a class="button-link secondary" href="/admin/logout.php">Log out</a>
            </div>
        </header>

        <section class="admin-form-panel">
            <h2>Add Menu Item</h2>
            <form class="menu-form" method="post" action="/admin/save-menu-item.php" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create">
                <label>
                    Category
                    <select name="category_id" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>"><?= e((string) $category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Name
                    <input type="text" name="name" required>
                </label>
                <label>
                    Price
                    <input type="number" name="price" min="0" step="0.01" required>
                </label>
                <label>
                    Description
                    <textarea name="description" rows="2"></textarea>
                </label>
                <label>
                    Photo
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                    <span class="field-hint">JPG, PNG, or WebP. Max 3 MB.</span>
                </label>
                <label class="checkbox-row">
                    <input type="checkbox" name="is_available" value="1" checked>
                    Available
                </label>
                <button type="submit">Add Item</button>
            </form>
        </section>

        <section class="table-panel">
            <h2>Existing Items</h2>
            <div class="responsive-table">
                <table class="menu-admin-table">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Available</th>
                            <th>Active</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($item['image_path'])): ?>
                                        <img class="admin-menu-thumb" src="<?= e((string) $item['image_path']) ?>" alt="<?= e((string) $item['name']) ?>">
                                    <?php else: ?>
                                        <div class="admin-menu-thumb empty-thumb">No photo</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form id="item-<?= (int) $item['id'] ?>" method="post" action="/admin/save-menu-item.php" enctype="multipart/form-data">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                        <input type="text" name="name" value="<?= e((string) $item['name']) ?>" required>
                                        <textarea name="description" rows="2"><?= e((string) ($item['description'] ?? '')) ?></textarea>
                                        <label class="compact-file">
                                            Replace photo
                                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                                        </label>
                                    </form>
                                </td>
                                <td>
                                    <select form="item-<?= (int) $item['id'] ?>" name="category_id" required>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?= (int) $category['id'] ?>" <?= (int) $category['id'] === (int) $item['category_id'] ? 'selected' : '' ?>>
                                                <?= e((string) $category['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td><input form="item-<?= (int) $item['id'] ?>" type="number" name="price" min="0" step="0.01" value="<?= e((string) $item['price']) ?>" required></td>
                                <td><input form="item-<?= (int) $item['id'] ?>" type="checkbox" name="is_available" value="1" <?= (int) $item['is_available'] === 1 ? 'checked' : '' ?>></td>
                                <td><?= (int) $item['is_active'] === 1 ? 'Active' : 'Hidden' ?></td>
                                <td class="table-actions">
                                    <button form="item-<?= (int) $item['id'] ?>" type="submit">Save</button>
                                    <form method="post" action="/admin/save-menu-item.php">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="<?= (int) $item['is_active'] === 1 ? 'deactivate' : 'activate' ?>">
                                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                        <button type="submit" class="<?= (int) $item['is_active'] === 1 ? 'danger' : '' ?>">
                                            <?= (int) $item['is_active'] === 1 ? 'Hide' : 'Restore' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
