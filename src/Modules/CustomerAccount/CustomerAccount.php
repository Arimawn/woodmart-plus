<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Modules\CustomerAccount;

use PixelStoreToolkit\Module;
use WC_Order;

final class CustomerAccount implements Module
{
    public function __construct(private string $pluginFile)
    {
    }

    public function id(): string
    {
        return 'customer_account';
    }

    public function label(): string
    {
        return __('خلاصهٔ سفارش‌ها در حساب مشتری', 'pixel-store-toolkit');
    }

    public function enabledByDefault(): bool
    {
        return true;
    }

    public function register(): void
    {
        add_action('woocommerce_account_dashboard', [$this, 'render']);
        add_action('wp_enqueue_scripts', [$this, 'enqueueStyles']);
    }

    public function enqueueStyles(): void
    {
        if (!is_user_logged_in() || !is_account_page() || is_wc_endpoint_url()) {
            return;
        }

        $asset = 'assets/css/customer-account.css';
        wp_enqueue_style(
            'pixel-store-toolkit-customer-account',
            plugins_url($asset, $this->pluginFile),
            [],
            (string) filemtime(dirname($this->pluginFile) . '/' . $asset)
        );
    }

    public function render(): void
    {
        $customerId = get_current_user_id();

        if ($customerId <= 0) {
            return;
        }

        $results = wc_get_orders([
            'type' => 'shop_order',
            'customer_id' => $customerId,
            'limit' => 3,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        $orders = array_filter(
            $results,
            static fn ($order): bool => $order instanceof WC_Order && $order->get_customer_id() === $customerId
        );

        require __DIR__ . '/views/recent-orders.php';
    }
}
