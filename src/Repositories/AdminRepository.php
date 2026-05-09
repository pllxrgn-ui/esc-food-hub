<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class AdminRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findActiveByUsername(string $username): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, username, password_hash
             FROM admins
             WHERE username = :username AND is_active = 1
             LIMIT 1'
        );
        $stmt->execute(['username' => trim($username)]);
        $admin = $stmt->fetch();

        return $admin === false ? null : $admin;
    }
}

