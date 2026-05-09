<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class MenuRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function groupedActiveMenu(): array
    {
        $stmt = $this->pdo->query(
            'SELECT c.id AS category_id, c.name AS category_name, i.id, i.name, i.description, i.price, i.is_available, i.image_path
             FROM menu_categories c
             LEFT JOIN menu_items i ON i.category_id = c.id AND i.is_active = 1
             WHERE c.is_active = 1
             ORDER BY c.sort_order ASC, c.name ASC, i.name ASC'
        );

        $groups = [];

        foreach ($stmt->fetchAll() as $row) {
            $categoryId = (int) $row['category_id'];

            if (!isset($groups[$categoryId])) {
                $groups[$categoryId] = [
                    'id' => $categoryId,
                    'name' => $row['category_name'],
                    'items' => [],
                ];
            }

            if ($row['id'] !== null) {
                $groups[$categoryId]['items'][] = $row;
            }
        }

        return array_values($groups);
    }

    public function categories(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, name
             FROM menu_categories
             WHERE is_active = 1
             ORDER BY sort_order ASC, name ASC'
        );

        return $stmt->fetchAll();
    }

    public function adminItems(): array
    {
        $stmt = $this->pdo->query(
            'SELECT i.id, i.category_id, i.name, i.description, i.price, i.is_available, i.is_active, i.image_path, c.name AS category_name
             FROM menu_items i
             INNER JOIN menu_categories c ON c.id = i.category_id
             ORDER BY c.sort_order ASC, i.name ASC'
        );

        return $stmt->fetchAll();
    }

    public function findActiveItemById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, category_id, name, description, price, is_available
             FROM menu_items
             WHERE id = :id AND is_active = 1
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $item = $stmt->fetch();

        return $item === false ? null : $item;
    }

    public function createItem(array $data): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO menu_items (category_id, name, description, price, is_available, image_path)
             VALUES (:category_id, :name, :description, :price, :is_available, :image_path)'
        );
        $stmt->execute($data);
    }

    public function updateItem(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE menu_items
             SET category_id = :category_id,
                 name = :name,
                 description = :description,
                 price = :price,
                 is_available = :is_available,
                 image_path = COALESCE(:image_path, image_path)
             WHERE id = :id'
        );
        $data['id'] = $id;
        $stmt->execute($data);
    }

    public function setActive(int $id, bool $active): void
    {
        $stmt = $this->pdo->prepare('UPDATE menu_items SET is_active = :is_active WHERE id = :id');
        $stmt->execute(['id' => $id, 'is_active' => $active ? 1 : 0]);
    }
}
