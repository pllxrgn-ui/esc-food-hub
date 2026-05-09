<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Support/csrf.php';

function testCsrfTokenValidatesCurrentSessionToken(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    unset($_SESSION['csrf_token']);
    $token = csrf_token();

    assertTrue($token !== '', 'CSRF token should be generated.');
    assertTrue(verify_csrf_token($token), 'Current CSRF token should validate.');
    assertTrue(!verify_csrf_token('invalid-token'), 'Invalid CSRF token should be rejected.');
}

