<?php

declare(strict_types=1);

namespace App\Services;

use App\Validators\OrderValidator;
use InvalidArgumentException;

final class OrderService
{
    public function __construct(
        private object $menuRepository,
        private object $stationRepository,
        private object $orderRepository,
        private OrderValidator $validator
    ) {
    }

    public function createCustomerOrder(string $pcCode, array $items, string $notes): array
    {
        $pcCode = strtoupper(trim($pcCode));
        $this->validator->validate($pcCode, $items);

        $station = $this->stationRepository->findActiveByCode($pcCode);

        if ($station === null) {
            throw new InvalidArgumentException('Selected PC station was not found.');
        }

        $orderItems = [];
        $totalCents = 0;

        foreach ($items as $item) {
            $menuItemId = (int) $item['menu_item_id'];
            $quantity = (int) $item['quantity'];
            $menuItem = $this->menuRepository->findActiveItemById($menuItemId);

            if ($menuItem === null || (int) $menuItem['is_available'] !== 1) {
                throw new InvalidArgumentException('One or more selected items are unavailable.');
            }

            $priceCents = $this->moneyToCents((string) $menuItem['price']);
            $subtotalCents = $priceCents * $quantity;
            $totalCents += $subtotalCents;

            $orderItems[] = [
                'menu_item_id' => $menuItemId,
                'item_name_snapshot' => (string) $menuItem['name'],
                'price_snapshot' => $this->centsToMoney($priceCents),
                'quantity' => $quantity,
                'subtotal' => $this->centsToMoney($subtotalCents),
            ];
        }

        $orderData = [
            'order_number' => $this->makeOrderNumber(),
            'pc_station_id' => (int) $station['id'],
            'status' => 'pending',
            'payment_method' => 'time_bill',
            'total_amount' => $this->centsToMoney($totalCents),
            'notes' => trim($notes),
        ];

        return $this->orderRepository->createOrder($orderData, $orderItems);
    }

    public function updateStatus(int $orderId, string $status, ?int $adminId): void
    {
        $allowed = ['pending', 'preparing', 'ready', 'delivered', 'cancelled'];

        if ($orderId <= 0 || !in_array($status, $allowed, true)) {
            throw new InvalidArgumentException('Invalid order status update.');
        }

        $this->orderRepository->updateStatus($orderId, $status, $adminId);
    }

    private function makeOrderNumber(): string
    {
        return 'ESC-' . date('Ymd-His') . '-' . random_int(100, 999);
    }

    private function moneyToCents(string $amount): int
    {
        $normalized = number_format((float) $amount, 2, '.', '');

        return (int) str_replace('.', '', $normalized);
    }

    private function centsToMoney(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
