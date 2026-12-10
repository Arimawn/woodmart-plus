<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Modules\CustomerAccount;

final class AccountNavigation
{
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

    public static function hasEndpoint(): bool
    {
        global $wp;

        foreach (array_keys($wp->query_vars ?? []) as $key) {
            if ($key !== 'pagename' && has_action('woocommerce_account_' . $key . '_endpoint')) {
                return true;
            }
        }

        return is_wc_endpoint_url();
    }
}
