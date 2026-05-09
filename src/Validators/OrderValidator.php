<?php

declare(strict_types=1);

namespace App\Validators;

use InvalidArgumentException;

final class OrderValidator
{
    public function validate(string $pcCode, array $items): void
    {
        if (trim($pcCode) === '') {
            throw new InvalidArgumentException('PC station is required.');
        }

        if ($items === []) {
            throw new InvalidArgumentException('Please select at least one item.');
        }

        foreach ($items as $item) {
            $menuItemId = (int) ($item['menu_item_id'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 0);

            if ($menuItemId <= 0 || $quantity <= 0) {
                throw new InvalidArgumentException('Order items must have valid item IDs and quantities.');
            }
        }
    }
}
