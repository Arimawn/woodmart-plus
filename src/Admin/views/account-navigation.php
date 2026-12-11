<?php

use PixelStoreToolkit\Modules\CustomerAccount\AccountNavigation;
use PixelStoreToolkit\Modules\CustomerAccount\AccountSettings;

defined('ABSPATH') || exit;
settings_errors();
$preferences = $accountOptions['navigation'];
$locations = [
    'panel' => __('پنل مشتری', 'pixel-store-toolkit'),
    'header' => __('منوی زیر نام کاربر', 'pixel-store-toolkit'),
];
?>
<form class="pst-admin-form" id="pst-admin-navigation-form" method="post" action="<?php echo esc_url(admin_url('options.php')); ?>">
    <?php settings_fields(AccountSettings::GROUP); ?>
    <section class="pst-admin-card pst-admin-settings pst-admin-menu" aria-labelledby="pst-admin-menu-heading">
        <div class="pst-admin-settings__header">
            <h2 id="pst-admin-menu-heading"><?php esc_html_e('لینک‌های حساب کاربری', 'pixel-store-toolkit'); ?></h2>
            <p><?php esc_html_e('ترتیب لینک‌ها را با پیکان‌ها تغییر دهید. ستون «منوی زیر نام کاربر» برای هدر WoodMart است.', 'pixel-store-toolkit'); ?></p>
        </div>
        <?php if (!$accountEnabled) : ?>
            <p class="pst-admin-menu__notice">
                <?php esc_html_e('برای اعمال این تنظیمات در فروشگاه، ماژول حساب مشتری را فعال کنید.', 'pixel-store-toolkit'); ?>
                <a href="<?php echo esc_url($pageUrl($modulesPage)); ?>"><?php esc_html_e('مدیریت ماژول‌ها', 'pixel-store-toolkit'); ?></a>
            </p>
        <?php endif; ?>
        <div class="pst-admin-menu__heading" aria-hidden="true">
            <span><?php esc_html_e('عنوان لینک', 'pixel-store-toolkit'); ?></span>
            <?php foreach ($locations as $locationLabel) : ?>
                <span><?php echo esc_html($locationLabel); ?></span>
            <?php endforeach; ?>
            <span><?php esc_html_e('ترتیب', 'pixel-store-toolkit'); ?></span>
        </div>
        <ul class="pst-admin-menu__rows" data-pst-menu-rows>
            <?php foreach ($menuItems as $endpoint => $label) : ?>
                <?php $label = AccountNavigation::label($endpoint, $label); ?>
                <li class="pst-admin-menu__row">
                    <div class="pst-admin-menu__label">
                        <span class="dashicons dashicons-<?php echo esc_attr(AccountNavigation::icon($endpoint)); ?>" aria-hidden="true"></span>
                        <strong><?php echo esc_html($label); ?></strong>
                    </div>
                    <?php foreach ($locations as $location => $locationLabel) : ?>
                        <?php $field = AccountSettings::OPTION . '[navigation][' . $endpoint . '][' . $location . ']'; ?>
                        <label class="pst-admin-menu__setting">
                            <span><?php echo esc_html($locationLabel); ?></span>
                            <input type="hidden" name="<?php echo esc_attr($field); ?>" value="0">
                            <input type="checkbox" class="pst-admin-switch" name="<?php echo esc_attr($field); ?>" value="1"
                                aria-label="<?php echo esc_attr(sprintf(
                                    /* translators: 1: account link, 2: menu name. */
                                    __('نمایش «%1$s» در «%2$s»', 'pixel-store-toolkit'),
                                    $label,
                                    $locationLabel
                                )); ?>" <?php checked($preferences[$endpoint][$location] ?? '1', '1'); ?>>
                        </label>
                    <?php endforeach; ?>
                    <div class="pst-admin-menu__moves" hidden>
                        <button type="button" class="button" data-pst-move="up"
                            aria-label="<?php echo esc_attr(sprintf(
                                /* translators: %s: account link. */
                                __('انتقال «%s» به بالا', 'pixel-store-toolkit'), $label
                            )); ?>">
                            <span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span>
                        </button>
                        <button type="button" class="button" data-pst-move="down"
                            aria-label="<?php echo esc_attr(sprintf(
                                /* translators: %s: account link. */
                                __('انتقال «%s» به پایین', 'pixel-store-toolkit'), $label
                            )); ?>">
                            <span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span>
                        </button>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="screen-reader-text" data-pst-menu-status role="status"></p>
    </section>
</form>
