<?php

use PixelStoreToolkit\Modules\CustomerAccount\AccountNavigation;

defined('ABSPATH') || exit;

$customer = wp_get_current_user();
$name = trim($customer->display_name) ?: __('حساب مشتری', 'pixel-store-toolkit');
$initial = wp_html_excerpt($name, 1, '');
$dashboardActive = !AccountNavigation::hasEndpoint();
?>
<div class="pst-account-sidebar">
    <div class="pst-account-profile">
        <span class="pst-account-profile__avatar" aria-hidden="true"><?php echo esc_html($initial); ?></span>
        <div>
            <strong><?php echo esc_html($name); ?></strong>
            <span><?php esc_html_e('حساب کاربری', 'pixel-store-toolkit'); ?></span>
        </div>
    </div>
    <?php do_action('woocommerce_before_account_navigation'); ?>
    <nav class="woocommerce-MyAccount-navigation pst-account-nav" aria-label="<?php esc_attr_e('صفحه‌های حساب مشتری', 'pixel-store-toolkit'); ?>">
        <ul class="pst-account-nav__list">
            <?php foreach (wc_get_account_menu_items() as $endpoint => $label) : ?>
                <?php
                $endpoint = (string) $endpoint;
                $classes = wc_get_account_menu_item_classes($endpoint);
                $active = $endpoint === 'dashboard'
                    ? $dashboardActive
                    : in_array('is-active', explode(' ', $classes), true);
                ?>
                <li class="<?php echo esc_attr($classes); ?>">
                    <a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>"<?php echo $active ? ' aria-current="page"' : ''; ?>>
                        <span class="dashicons dashicons-<?php echo esc_attr(AccountNavigation::icon($endpoint)); ?>" aria-hidden="true"></span>
                        <span><?php echo esc_html(AccountNavigation::label($endpoint, $label)); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php do_action('woocommerce_after_account_navigation'); ?>
</div>
