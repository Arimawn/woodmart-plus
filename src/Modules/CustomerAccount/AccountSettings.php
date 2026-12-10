<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Modules\CustomerAccount;

final class AccountSettings
{
    public const GROUP = 'pixel-store-toolkit-customer-account';
    public const OPTION = 'pixel_store_toolkit_customer_account';
    public const ORDER_LIMITS = [3, 5, 8];
    private const DEFAULTS = [
        'accent_color' => '#087b6c',
        'recent_orders' => '1',
        'order_limit' => 3,
    ];

    public function register(): void
    {
        register_setting(self::GROUP, self::OPTION, [
            'type' => 'array',
            'sanitize_callback' => [$this, 'sanitize'],
            'show_in_rest' => false,
        ]);
    }

    public function get(): array
    {
        return array_replace(self::DEFAULTS, $this->validValues(get_option(self::OPTION, [])));
    }

    public function sanitize(mixed $input): array
    {
        return array_replace($this->get(), $this->validValues($input));
    }

    private function validValues(mixed $input): array
    {
        if (!is_array($input)) {
            return [];
        }

        $values = [];
        $color = $input['accent_color'] ?? null;

        if (is_string($color) && preg_match('/\A#[0-9a-f]{6}\z/i', $color)) {
            $values['accent_color'] = strtolower($color);
        }

        $showOrders = $input['recent_orders'] ?? null;

        if ($showOrders === '1' || $showOrders === '0') {
            $values['recent_orders'] = $showOrders;
        }

        $limit = $input['order_limit'] ?? null;

        if (is_string($limit) && ctype_digit($limit)) {
            $limit = (int) $limit;
        }

        if (in_array($limit, self::ORDER_LIMITS, true)) {
            $values['order_limit'] = $limit;
        }

        return $values;
    }
}
