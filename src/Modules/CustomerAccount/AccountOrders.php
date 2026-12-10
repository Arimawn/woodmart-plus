<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Modules\CustomerAccount;

use WC_Order;

final class AccountOrders
{
    public static function recent(int $customerId, int $limit): array
    {
        return array_filter(
            wc_get_orders(self::query($customerId) + [
                'limit' => $limit,
                'orderby' => 'date',
                'order' => 'DESC',
            ]),
            static fn ($order): bool => $order instanceof WC_Order && $order->get_customer_id() === $customerId
        );
    }

    public static function count(int $customerId, array $statuses): int
    {
        $result = wc_get_orders(self::query($customerId) + [
            'status' => $statuses,
            'limit' => 1,
            'paginate' => true,
            'return' => 'ids',
        ]);

        return (int) ($result->total ?? 0);
    }

    public static function statusTone(string $status): string
    {
        return match ($status) {
            'completed' => 'success',
            'pending', 'on-hold' => 'pending',
            'failed', 'cancelled' => 'error',
            default => 'neutral',
        };
    }

    private static function query(int $customerId): array
    {
        return [
            'type' => 'shop_order',
            'customer_id' => $customerId,
        ];
    }
}
