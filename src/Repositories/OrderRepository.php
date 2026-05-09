<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class OrderRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function createOrder(array $orderData, array $items): array
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO orders (order_number, pc_station_id, status, payment_method, total_amount, notes)
                 VALUES (:order_number, :pc_station_id, :status, :payment_method, :total_amount, :notes)'
            );
            $stmt->execute($orderData);
            $orderId = (int) $this->pdo->lastInsertId();

            $itemStmt = $this->pdo->prepare(
                'INSERT INTO order_items (order_id, menu_item_id, item_name_snapshot, price_snapshot, quantity, subtotal)
                 VALUES (:order_id, :menu_item_id, :item_name_snapshot, :price_snapshot, :quantity, :subtotal)'
            );

            foreach ($items as $item) {
                $itemStmt->execute([
                    'order_id' => $orderId,
                    'menu_item_id' => $item['menu_item_id'],
                    'item_name_snapshot' => $item['item_name_snapshot'],
                    'price_snapshot' => $item['price_snapshot'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            $logStmt = $this->pdo->prepare(
                'INSERT INTO order_status_logs (order_id, old_status, new_status, changed_by_admin_id)
                 VALUES (:order_id, NULL, :new_status, NULL)'
            );
            $logStmt->execute(['order_id' => $orderId, 'new_status' => $orderData['status']]);

            $this->pdo->commit();

            return [
                'id' => $orderId,
                'order_number' => $orderData['order_number'],
                'total_amount' => $orderData['total_amount'],
                'status' => $orderData['status'],
            ];
        } catch (\Throwable $exception) {
            $this->pdo->rollBack();
            throw $exception;
        }
    }

    public function activeOrders(): array
    {
        $stmt = $this->pdo->query(
            "SELECT o.id, o.order_number, o.status, o.payment_method, o.total_amount, o.notes, o.created_at,
                    p.pc_code, p.station_name
             FROM orders o
             INNER JOIN pc_stations p ON p.id = o.pc_station_id
             WHERE o.status IN ('pending', 'preparing', 'ready')
             ORDER BY o.created_at ASC"
        );

        $orders = $stmt->fetchAll();

        foreach ($orders as &$order) {
            $order['items'] = $this->itemsForOrder((int) $order['id']);
        }

        return $orders;
    }

    public function findByOrderNumber(string $orderNumber): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT o.id, o.order_number, o.status, o.payment_method, o.total_amount, o.notes, o.created_at,
                    p.pc_code, p.station_name
             FROM orders o
             INNER JOIN pc_stations p ON p.id = o.pc_station_id
             WHERE o.order_number = :order_number
             LIMIT 1'
        );
        $stmt->execute(['order_number' => trim($orderNumber)]);
        $order = $stmt->fetch();

        if ($order === false) {
            return null;
        }

        $order['items'] = $this->itemsForOrder((int) $order['id']);

        return $order;
    }

    public function updateStatus(int $orderId, string $status, ?int $adminId): void
    {
        $this->pdo->beginTransaction();

        try {
            $currentStmt = $this->pdo->prepare('SELECT status FROM orders WHERE id = :id FOR UPDATE');
            $currentStmt->execute(['id' => $orderId]);
            $current = $currentStmt->fetch();

            if ($current === false) {
                throw new \InvalidArgumentException('Order was not found.');
            }

            $completedSql = $status === 'delivered' ? ', completed_at = CURRENT_TIMESTAMP' : '';
            $updateStmt = $this->pdo->prepare("UPDATE orders SET status = :status {$completedSql} WHERE id = :id");
            $updateStmt->execute(['status' => $status, 'id' => $orderId]);

            $logStmt = $this->pdo->prepare(
                'INSERT INTO order_status_logs (order_id, old_status, new_status, changed_by_admin_id)
                 VALUES (:order_id, :old_status, :new_status, :admin_id)'
            );
            $logStmt->execute([
                'order_id' => $orderId,
                'old_status' => $current['status'],
                'new_status' => $status,
                'admin_id' => $adminId,
            ]);

            $this->pdo->commit();
        } catch (\Throwable $exception) {
            $this->pdo->rollBack();
            throw $exception;
        }
    }

    private function itemsForOrder(int $orderId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT item_name_snapshot, price_snapshot, quantity, subtotal
             FROM order_items
             WHERE order_id = :order_id
             ORDER BY id ASC'
        );
        $stmt->execute(['order_id' => $orderId]);

        return $stmt->fetchAll();
    }
}

