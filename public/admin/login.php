<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../src/Support/autoload.php';
require_once __DIR__ . '/../../src/Support/csrf.php';

use App\Database\Connection;
use App\Repositories\AdminRepository;
use App\Services\AuthService;

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        $error = 'Security check failed. Please refresh and try again.';
    } else {
    $service = new AuthService(new AdminRepository(Connection::get()));

    if ($service->attemptLogin((string) ($_POST['username'] ?? ''), (string) ($_POST['password'] ?? ''))) {
        header('Location: /admin/dashboard.php');
        exit;
    }

    $error = 'Invalid username or password.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - ESC Food Hub</title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
    <main class="center-shell">
        <form class="auth-panel" method="post">
            <?= csrf_field() ?>
            <p class="eyebrow">Admin Access</p>
            <h1>ESC Food Hub</h1>
            <?php if ($error !== null): ?>
                <p class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <label>
                Username
                <input type="text" name="username" autocomplete="username" required>
            </label>
            <label>
                Password
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <button type="submit">Log In</button>
            <p class="help-text">Seed login: admin / password. Change this before real use.</p>
        </form>
    </main>
</body>
</html>
