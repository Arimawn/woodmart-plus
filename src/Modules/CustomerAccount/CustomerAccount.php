<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Modules\CustomerAccount;

use PixelStoreToolkit\Module;
use WC_Order;

final class CustomerAccount implements Module
{
    private int $accountDepth = 0;

    public function __construct(
        private string $pluginFile,
        private AccountSettings $settings
    ) {
    }

    public function id(): string
    {
        return 'customer_account';
    }

    public function label(): string
    {
        return __('پنل حساب مشتری', 'pixel-store-toolkit');
    }

    public function enabledByDefault(): bool
    {
        return true;
    }

    public function register(): void
    {
        (new WoodMartAccountLayout())->register();
        (new WoodMartHeaderMenu($this->settings))->register();
        add_filter('wc_get_template', [$this, 'accountTemplate'], 20, 2);
        add_action('woocommerce_before_template_part', [$this, 'openAccount'], 10, 4);
        add_action('woocommerce_after_template_part', [$this, 'closeAccount'], 10, 1);
        add_action('woocommerce_account_dashboard', [$this, 'render']);
        add_action('wp_enqueue_scripts', [$this, 'enqueueStyles'], 30);
    }

    public function accountTemplate(string $path, string $template): string
    {
        if (!is_user_logged_in()) {
            return $path;
        }

        // A theme layout builder may render the dashboard outside the standard account wrapper.
        if ($template === 'myaccount/dashboard.php' && ($this->accountDepth > 0 || is_account_page())) {
            return __DIR__ . '/views/dashboard.php';
        }

        if ($template === 'myaccount/navigation.php' && $this->accountDepth > 0) {
            return __DIR__ . '/views/navigation.php';
        }

        return $path;
    }

    public function openAccount(string $template, mixed $templatePath, string $located, mixed $args): void
    {
        if ($template === 'myaccount/my-account.php' && is_user_logged_in()) {
            ++$this->accountDepth;
            // Keep the theme's account shell and its hooks inside our styling boundary.
            echo '<div class="pst-account">';
            require __DIR__ . '/views/masthead.php';
        }

        if ($template === 'myaccount/view-order.php' && $this->accountDepth > 0) {
            $order = is_array($args) ? ($args['order'] ?? null) : null;

            if ($order instanceof WC_Order && $order->get_customer_id() === get_current_user_id()) {
                require __DIR__ . '/views/order-overview.php';
            }
        }
    }

    public function closeAccount(string $template): void
    {
        if ($template === 'myaccount/my-account.php' && $this->accountDepth > 0) {
            echo '</div>';
            --$this->accountDepth;
        }
    }

    public function enqueueStyles(): void
    {
        if (!is_user_logged_in() || !is_account_page() || is_wc_endpoint_url('lost-password')) {
            return;
        }

        $handle = 'pixel-store-toolkit-customer-account';
        $asset = 'assets/css/customer-account.css';
        wp_enqueue_style(
            $handle,
            plugins_url($asset, $this->pluginFile),
            ['dashicons'],
            (string) filemtime(dirname($this->pluginFile) . '/' . $asset)
        );
        $accent = $this->settings->get()['accent_color'];
        wp_add_inline_style($handle, '.pst-account, .pst-account-dashboard { --pst-accent: ' . $accent . '; }');
    }

    public function render(): void
    {
        $customerId = get_current_user_id();

        if ($customerId <= 0) {
            return;
        }

        $settings = $this->settings->get();
        $menu = AccountNavigation::items('panel', $settings['navigation']);

        if ($settings['recent_orders'] !== '1' || !isset($menu['orders'])) {
            return;
        }

        $orders = AccountOrders::recent($customerId, $settings['order_limit']);

        require __DIR__ . '/views/recent-orders.php';
    }
}
