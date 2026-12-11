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
        'order_stats' => '1',
        'shortcuts' => '1',
        'navigation' => [],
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
        $saved = $this->get();
        $updated = $this->validValues($input);

        if (isset($updated['navigation'])) {
            $updated['navigation'] += $saved['navigation'];
        }

        return array_replace($saved, $updated);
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

        foreach (['recent_orders', 'order_stats', 'shortcuts'] as $key) {
            $value = $input[$key] ?? null;
            if ($value === '1' || $value === '0') {
                $values[$key] = $value;
            }
        }

        $limit = $input['order_limit'] ?? null;

        if (is_string($limit) && ctype_digit($limit)) {
            $limit = (int) $limit;
        }

        if (in_array($limit, self::ORDER_LIMITS, true)) {
            $values['order_limit'] = $limit;
        }

        if (isset($input['navigation']) && is_array($input['navigation'])) {
            $values['navigation'] = [];
            foreach ($input['navigation'] as $endpoint => $row) {
                if (!is_string($endpoint) || !preg_match('/\A[a-z0-9_-]{1,100}\z/', $endpoint) || !is_array($row)) {
                    continue;
                }

                $panel = $row['panel'] ?? null;
                $header = $row['header'] ?? null;
                if (in_array($panel, ['0', '1'], true) && in_array($header, ['0', '1'], true)) {
                    $values['navigation'][$endpoint] = ['panel' => $panel, 'header' => $header];
                }
            }
        }

        return $values;
    }
}
