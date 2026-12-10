<?php

use PixelStoreToolkit\Modules\CustomerAccount\AccountNavigation;

defined('ABSPATH') || exit;

$name = trim(wp_get_current_user()->display_name);
$menu = wc_get_account_menu_items();
$shortcuts = array_intersect(['orders', 'edit-address', 'edit-account', 'downloads', 'payment-methods'], array_keys($menu));
?>
<div class="pst-account-dashboard">
    <header class="pst-account-hero">
        <div class="pst-account-hero__content">
            <span class="pst-account-hero__label"><?php esc_html_e('پیشخوان حساب', 'pixel-store-toolkit'); ?></span>
            <h2>
                <?php
                /* translators: %s: customer display name. */
                $greeting = $name ? sprintf(__('سلام، %s', 'pixel-store-toolkit'), $name) : __('خوش آمدید', 'pixel-store-toolkit');
                echo esc_html($greeting);
                ?>
            </h2>
            <?php if (isset($menu['orders'])) : ?>
                <a class="pst-account-hero__action" href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>">
                    <?php esc_html_e('مشاهدهٔ سفارش‌ها', 'pixel-store-toolkit'); ?>
                    <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
                </a>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($shortcuts) : ?>
        <nav class="pst-account-shortcuts" aria-label="<?php esc_attr_e('دسترسی سریع', 'pixel-store-toolkit'); ?>">
            <?php foreach ($shortcuts as $endpoint) : ?>
                <a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>">
                    <span class="pst-account-shortcuts__icon dashicons dashicons-<?php echo esc_attr(AccountNavigation::icon($endpoint)); ?>" aria-hidden="true"></span>
                    <span><?php echo esc_html(AccountNavigation::label($endpoint, $menu[$endpoint])); ?></span>
                    <span class="pst-account-shortcuts__arrow dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
                </a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>

    <?php
    do_action('woocommerce_account_dashboard');
    do_action('woocommerce_before_my_account');
    do_action('woocommerce_after_my_account');
    ?>
</div>
