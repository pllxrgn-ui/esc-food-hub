<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class StationRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findActiveByCode(string $pcCode): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, pc_code, station_name
             FROM pc_stations
             WHERE pc_code = :pc_code AND is_active = 1
             LIMIT 1'
        );
        $stmt->execute(['pc_code' => strtoupper(trim($pcCode))]);
        $station = $stmt->fetch();

        return $station === false ? null : $station;
    }
}

