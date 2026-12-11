<?php

use PixelStoreToolkit\Modules\CustomerAccount\AccountNavigation;
use PixelStoreToolkit\Modules\CustomerAccount\AccountOrders;
use PixelStoreToolkit\Modules\CustomerAccount\AccountSettings;
use PixelStoreToolkit\Modules\CustomerAccount\WoodMartAccountLayout;

defined('ABSPATH') || exit;

$customer = wp_get_current_user();
$name = trim($customer->first_name ?: $customer->display_name);
$options = (new AccountSettings())->get();
$menu = AccountNavigation::items('panel', $options['navigation']);
$shortcuts = array_intersect(['edit-address', 'edit-account', 'downloads', 'payment-methods'], array_keys($menu));
?>
<div class="pst-account-dashboard">
    <header class="pst-account-hero">
        <div class="pst-account-hero__content">
            <span class="pst-account-symbol dashicons dashicons-dashboard" aria-hidden="true"></span>
            <div>
                <h2>
                    <?php
                    /* translators: %s: customer first name or display name. */
                    $greeting = $name ? sprintf(__('سلام، %s', 'pixel-store-toolkit'), $name) : __('خوش آمدید', 'pixel-store-toolkit');
                    echo esc_html($greeting);
                    ?>
                </h2>
                <?php if (isset($menu['orders'])) : ?>
                    <p><?php esc_html_e('برای دیدن وضعیت خریدها، سفارش‌هایت را باز کن.', 'pixel-store-toolkit'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php if (isset($menu['orders'])) : ?>
            <a class="pst-account-hero__action" href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>">
                <?php esc_html_e('مشاهدهٔ سفارش‌ها', 'pixel-store-toolkit'); ?>
                <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
            </a>
        <?php endif; ?>
    </header>

    <?php if ($options['order_stats'] === '1' && isset($menu['orders']) && $customer->ID > 0) : ?>
        <dl class="pst-account-figures">
            <div>
                <span class="pst-account-symbol pst-account-symbol--neutral dashicons dashicons-clipboard" aria-hidden="true"></span>
                <dt><?php esc_html_e('همهٔ سفارش‌ها', 'pixel-store-toolkit'); ?></dt>
                <dd><?php echo esc_html(number_format_i18n(AccountOrders::count($customer->ID, array_keys(wc_get_order_statuses())))); ?></dd>
            </div>
            <div>
                <span class="pst-account-symbol pst-account-symbol--pending dashicons dashicons-clock" aria-hidden="true"></span>
                <dt><?php esc_html_e('در حال انجام', 'pixel-store-toolkit'); ?></dt>
                <dd><?php echo esc_html(number_format_i18n(AccountOrders::count($customer->ID, ['wc-processing']))); ?></dd>
            </div>
            <div>
                <span class="pst-account-symbol pst-account-symbol--success dashicons dashicons-yes-alt" aria-hidden="true"></span>
                <dt><?php esc_html_e('تکمیل‌شده', 'pixel-store-toolkit'); ?></dt>
                <dd><?php echo esc_html(number_format_i18n(AccountOrders::count($customer->ID, ['wc-completed']))); ?></dd>
            </div>
        </dl>
    <?php endif; ?>

    <?php
    WoodMartAccountLayout::renderDashboardExtensions();
    do_action('woocommerce_before_my_account');
    do_action('woocommerce_after_my_account');
    ?>

    <?php if ($options['shortcuts'] === '1' && $shortcuts) : ?>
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
</div>
