<?php

use PixelStoreToolkit\Modules\CustomerAccount\AccountSettings;

defined('ABSPATH') || exit;
settings_errors();
$option = AccountSettings::OPTION;
?>
<div class="pst-admin-account-grid">
    <form class="pst-admin-form" id="pst-admin-account-form" method="post" action="<?php echo esc_url(admin_url('options.php')); ?>">
        <?php settings_fields(AccountSettings::GROUP); ?>
        <section class="pst-admin-card pst-admin-settings">
            <div class="pst-admin-settings__header">
                <h2><?php esc_html_e('ظاهر و محتوای پنل', 'pixel-store-toolkit'); ?></h2>
            </div>

            <label class="pst-admin-field">
                <span class="pst-admin-field__text">
                    <strong><?php esc_html_e('رنگ تأکیدی', 'pixel-store-toolkit'); ?></strong>
                    <span><?php esc_html_e('برای نشانگر بخش فعال، آیکون‌ها و پس‌زمینهٔ خوشامدگویی.', 'pixel-store-toolkit'); ?></span>
                </span>
                <input class="pst-admin-color" type="color" dir="ltr" name="<?php echo esc_attr($option . '[accent_color]'); ?>"
                    value="<?php echo esc_attr($accountOptions['accent_color']); ?>">
            </label>

            <label class="pst-admin-field">
                <span class="pst-admin-field__text">
                    <strong><?php esc_html_e('نمایش سفارش‌های اخیر', 'pixel-store-toolkit'); ?></strong>
                    <span><?php esc_html_e('فهرست کوتاه سفارش‌ها در پیشخوان مشتری نمایش داده می‌شود.', 'pixel-store-toolkit'); ?></span>
                </span>
                <span class="pst-admin-field__control">
                    <input type="hidden" name="<?php echo esc_attr($option . '[recent_orders]'); ?>" value="0">
                    <input class="pst-admin-switch" type="checkbox" name="<?php echo esc_attr($option . '[recent_orders]'); ?>"
                        value="1" <?php checked($accountOptions['recent_orders'], '1'); ?>>
                </span>
            </label>

            <label class="pst-admin-field">
                <span class="pst-admin-field__text">
                    <strong><?php esc_html_e('تعداد سفارش‌ها', 'pixel-store-toolkit'); ?></strong>
                    <span><?php esc_html_e('حداکثر تعداد ردیف‌ها در فهرست سفارش‌های اخیر.', 'pixel-store-toolkit'); ?></span>
                </span>
                <select name="<?php echo esc_attr($option . '[order_limit]'); ?>">
                    <?php foreach (AccountSettings::ORDER_LIMITS as $limit) : ?>
                        <option value="<?php echo esc_attr((string) $limit); ?>" <?php selected($accountOptions['order_limit'], $limit); ?>>
                            <?php echo esc_html(number_format_i18n($limit)); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <?php
            $dashboardOptions = [
                'order_stats' => __('کارت‌های آمار سفارش', 'pixel-store-toolkit'),
                'shortcuts' => __('لینک‌های دسترسی سریع', 'pixel-store-toolkit'),
            ];
            foreach ($dashboardOptions as $key => $label) :
                $field = $option . '[' . $key . ']';
                ?>
                <label class="pst-admin-field">
                    <span class="pst-admin-field__text"><strong><?php echo esc_html($label); ?></strong></span>
                    <span class="pst-admin-field__control">
                        <input type="hidden" name="<?php echo esc_attr($field); ?>" value="0">
                        <input class="pst-admin-switch" type="checkbox" name="<?php echo esc_attr($field); ?>"
                            value="1" <?php checked($accountOptions[$key], '1'); ?>>
                    </span>
                </label>
            <?php endforeach; ?>

        </section>
    </form>

    <aside class="pst-admin-card pst-admin-account-side">
        <span class="pst-admin-card__icon dashicons dashicons-admin-users" aria-hidden="true"></span>
        <h2><?php esc_html_e('پنل مشتری در فروشگاه', 'pixel-store-toolkit'); ?></h2>
        <p>
            <?php
            echo $accountEnabled
                ? esc_html__('پنل فعال است. پس از ورود به فروشگاه می‌توانید تنظیمات ذخیره‌شده را در حساب خودتان ببینید.', 'pixel-store-toolkit')
                : esc_html__('برای نمایش پنل در فروشگاه، ماژول حساب مشتری را فعال کنید.', 'pixel-store-toolkit');
            ?>
        </p>
        <?php
        $previewUrl = $accountEnabled ? wc_get_page_permalink('myaccount') : $pageUrl($modulesPage);
        $previewLabel = $accountEnabled ? __('بازکردن حساب مشتری', 'pixel-store-toolkit') : __('مدیریت ماژول‌ها', 'pixel-store-toolkit');
        ?>
        <a class="pst-admin-link" href="<?php echo esc_url($previewUrl); ?>">
            <?php echo esc_html($previewLabel); ?>
            <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
        </a>
    </aside>
</div>
