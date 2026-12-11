<?php

use PixelStoreToolkit\Modules\CustomerAccount\AccountNavigation;

defined('ABSPATH') || exit;
?>
<div class="<?php echo esc_attr($classes . ' pst-header-account-menu'); ?>">
    <ul class="wd-sub-menu" aria-label="<?php esc_attr_e('منوی حساب مشتری', 'pixel-store-toolkit'); ?>">
        <?php foreach ($items as $endpoint => $label) : ?>
            <li class="<?php echo esc_attr(wc_get_account_menu_item_classes($endpoint)); ?>">
                <a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>"<?php echo $current === $endpoint ? ' aria-current="page"' : ''; ?>>
                    <span><?php echo esc_html(AccountNavigation::label($endpoint, $label)); ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
