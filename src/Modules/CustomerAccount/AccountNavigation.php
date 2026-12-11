<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Modules\CustomerAccount;

final class AccountNavigation
{
    public static function items(?string $location = null, ?array $preferences = null): array
    {
        $items = wc_get_account_menu_items();
        $preferences ??= (new AccountSettings())->get()['navigation'];
        $ordered = [];

        foreach ($preferences as $endpoint => $row) {
            if (!isset($items[$endpoint])) {
                continue;
            }

            if ($location === null || $row[$location] !== '0') {
                $ordered[$endpoint] = $items[$endpoint];
            }
            unset($items[$endpoint]);
        }

        // New WooCommerce endpoints are visible until the administrator configures them.
        return $ordered + $items;
    }

    public static function label(string $endpoint, string $label): string
    {
        if (get_locale() !== 'fa_IR') {
            return $label;
        }

        return match ([$endpoint, $label]) {
            ['dashboard', 'Dashboard'] => __('پیشخوان', 'pixel-store-toolkit'),
            ['orders', 'Orders'] => __('سفارش‌ها', 'pixel-store-toolkit'),
            ['downloads', 'Downloads'] => __('دانلودها', 'pixel-store-toolkit'),
            ['edit-address', 'Address'], ['edit-address', 'Addresses'] => __('آدرس‌ها', 'pixel-store-toolkit'),
            ['edit-account', 'Account details'] => __('اطلاعات حساب', 'pixel-store-toolkit'),
            ['payment-methods', 'Payment methods'] => __('روش‌های پرداخت', 'pixel-store-toolkit'),
            ['customer-logout', 'Log out'] => __('خروج', 'pixel-store-toolkit'),
            default => $label,
        };
    }

    public static function icon(string $endpoint): string
    {
        return match ($endpoint) {
            'dashboard' => 'dashboard',
            'orders' => 'clipboard',
            'downloads' => 'download',
            'edit-address' => 'location',
            'edit-account' => 'admin-users',
            'payment-methods' => 'money-alt',
            'customer-logout' => 'exit',
            default => 'arrow-left-alt2',
        };
    }

    public static function activeItem(array $items): string
    {
        global $wp;

        foreach (array_keys($wp->query_vars ?? []) as $key) {
            if ($key === 'pagename' || !has_action('woocommerce_account_' . $key . '_endpoint')) {
                continue;
            }

            $item = match ($key) {
                'view-order' => 'orders',
                'add-payment-method' => 'payment-methods',
                default => $key,
            };

            return isset($items[$item]) ? $item : '';
        }

        return is_wc_endpoint_url() ? '' : 'dashboard';
    }
}
