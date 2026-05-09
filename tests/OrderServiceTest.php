<?php

declare(strict_types=1);

use App\Services\OrderService;
use App\Validators\OrderValidator;

final class FakeMenuRepository
{
    private array $items = [
        1 => ['id' => 1, 'name' => 'Burger', 'price' => '55.00', 'is_available' => 1],
        2 => ['id' => 2, 'name' => 'Iced Tea', 'price' => '25.00', 'is_available' => 1],
        3 => ['id' => 3, 'name' => 'Fries', 'price' => '35.00', 'is_available' => 0],
    ];

    public function findActiveItemById(int $id): ?array
    {
        return $this->items[$id] ?? null;
    }
}

final class FakeStationRepository
{
    public function findActiveByCode(string $pcCode): ?array
    {
        if ($pcCode !== 'PC-01') {
            return null;
        }

        return ['id' => 1, 'pc_code' => 'PC-01'];
    }
}

final class FakeOrderRepository
{
    public ?array $createdOrder = null;

    public function createOrder(array $orderData, array $items): array
    {
        $this->createdOrder = ['order' => $orderData, 'items' => $items];

        return [
            'id' => 10,
            'order_number' => $orderData['order_number'],
            'total_amount' => $orderData['total_amount'],
            'status' => $orderData['status'],
        ];
    }
}

function assertTrue(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function assertSameValue(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($message . ' Expected: ' . var_export($expected, true) . ' Actual: ' . var_export($actual, true));
    }
}

function makeOrderService(?FakeOrderRepository &$orderRepository = null): OrderService
{
    $orderRepository = new FakeOrderRepository();

    return new OrderService(
        new FakeMenuRepository(),
        new FakeStationRepository(),
        $orderRepository,
        new OrderValidator()
    );
}

function testRejectsEmptyOrders(): void
{
    $service = makeOrderService();

    try {
        $service->createCustomerOrder('PC-01', [], '');
    } catch (InvalidArgumentException $exception) {
        assertSameValue('Please select at least one item.', $exception->getMessage(), 'Empty order should be rejected.');
        return;
    }

    throw new RuntimeException('Expected empty order exception.');
}

function testRejectsUnavailableItems(): void
{
    $service = makeOrderService();

    try {
        $service->createCustomerOrder('PC-01', [['menu_item_id' => 3, 'quantity' => 1]], '');
    } catch (InvalidArgumentException $exception) {
        assertSameValue('One or more selected items are unavailable.', $exception->getMessage(), 'Unavailable item should be rejected.');
        return;
    }

    throw new RuntimeException('Expected unavailable item exception.');
}

function testCreatesOrderWithServerCalculatedTotals(): void
{
    $service = makeOrderService($orderRepository);

    $order = $service->createCustomerOrder(
        'PC-01',
        [
            ['menu_item_id' => 1, 'quantity' => 2],
            ['menu_item_id' => 2, 'quantity' => 1],
        ],
        'No onions'
    );

    assertSameValue('pending', $order['status'], 'New order should start as pending.');
    assertSameValue('135.00', $order['total_amount'], 'Order total should use database item prices.');
    assertTrue(str_starts_with($order['order_number'], 'ESC-'), 'Order number should use ESC prefix.');
    assertSameValue('time_bill', $orderRepository->createdOrder['order']['payment_method'], 'Orders should be charged to the PC session bill.');
    assertSameValue('135.00', $orderRepository->createdOrder['order']['total_amount'], 'Repository should receive computed total.');
    assertSameValue('110.00', $orderRepository->createdOrder['items'][0]['subtotal'], 'First line subtotal should be computed.');
}
