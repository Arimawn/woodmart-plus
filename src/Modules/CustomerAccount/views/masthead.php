<?php

use PixelStoreToolkit\Modules\CustomerAccount\AccountNavigation;

defined('ABSPATH') || exit;

$items = wc_get_account_menu_items();
$current = AccountNavigation::activeItem($items);
$title = isset($items[$current])
    ? AccountNavigation::label($current, $items[$current])
    : __('حساب مشتری', 'pixel-store-toolkit');
?>
<header class="pst-account-masthead">
    <div class="pst-account-masthead__location">
        <span class="pst-account-symbol dashicons dashicons-<?php echo esc_attr(AccountNavigation::icon($current)); ?>" aria-hidden="true"></span>
        <div>
            <?php if (isset(AccountNavigation::items('panel')['dashboard'])) : ?>
                <a href="<?php echo esc_url(wc_get_account_endpoint_url('dashboard')); ?>">
                    <?php esc_html_e('حساب کاربری', 'pixel-store-toolkit'); ?>
                </a>
            <?php endif; ?>
            <strong><?php echo esc_html($title); ?></strong>
        </div>
    </div>
    <a class="pst-account-masthead__shop" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"
        aria-label="<?php esc_attr_e('بازگشت به فروشگاه', 'pixel-store-toolkit'); ?>">
        <span class="dashicons dashicons-store" aria-hidden="true"></span>
        <span class="pst-account-masthead__shop-label"><?php esc_html_e('بازگشت به فروشگاه', 'pixel-store-toolkit'); ?></span>
    </a>
</header>
