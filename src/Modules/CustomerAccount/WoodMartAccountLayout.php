<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Modules\CustomerAccount;

final class WoodMartAccountLayout
{
    private bool $useWooCommerceAccount = false;

    public function register(): void
    {
        add_filter('woodmart_layout_id', [$this, 'selectAccountLayout'], 99);
        add_filter('the_content', [$this, 'renderAccountPage'], PHP_INT_MAX);
    }

    public static function renderDashboardExtensions(): void
    {
        $hook = 'woocommerce_account_dashboard';
        $links = 'woodmart_my_account_links';
        $priority = has_action($hook, $links);

        if ($priority === false) {
            do_action($hook);
            return;
        }

        remove_action($hook, $links, $priority);

        try {
            do_action($hook);
        } finally {
            add_action($hook, $links, $priority);
        }
    }

    public function selectAccountLayout(mixed $layoutId): mixed
    {
        if (!is_numeric($layoutId) || (int) $layoutId <= 0 || !$this->isCustomerAccountPage()) {
            return $layoutId;
        }

        $layoutIdNumber = (int) $layoutId;

        if (get_post_type($layoutIdNumber) !== 'woodmart_layout'
            || get_post_meta($layoutIdNumber, 'wd_layout_type', true) !== 'my_account_page') {
            return $layoutId;
        }

        // Let WoodMart render the normal WordPress page so WooCommerce can own the account endpoints.
        $this->useWooCommerceAccount = true;

        return false;
    }

    public function renderAccountPage(string $content): string
    {
        if (!$this->useWooCommerceAccount || !$this->isCustomerAccountPage()
            || !is_main_query() || !in_the_loop() || get_the_ID() !== wc_get_page_id('myaccount')) {
            return $content;
        }

        // WooCommerce may already have rendered this page's shortcode before this filter.
        if (str_contains($content, '<div class="pst-account">')) {
            return $content;
        }

        return \WC_Shortcodes::my_account([]);
    }

    private function isCustomerAccountPage(): bool
    {
        $accountId = wc_get_page_id('myaccount');

        return $accountId > 0
            && is_user_logged_in()
            && !is_admin()
            && !is_preview()
            && !is_customize_preview()
            && is_page($accountId)
            && !is_wc_endpoint_url('lost-password')
            && !is_wc_endpoint_url('customer-logout')
            && !is_wc_endpoint_url('order-withdrawal');
    }
}
