<?php

declare(strict_types=1);

function testSeedAdminPasswordMatchesDocumentation(): void
{
    $seedSql = file_get_contents(__DIR__ . '/../database/seed.sql');

    if ($seedSql === false) {
        throw new RuntimeException('Could not read seed.sql.');
    }

    preg_match("/'ESC Admin', 'admin', '([^']+)'/", $seedSql, $matches);

    if (!isset($matches[1])) {
        throw new RuntimeException('Could not find seeded admin password hash.');
    }

    assertTrue(password_verify('password', $matches[1]), 'Seeded admin password must match README login.');
}

