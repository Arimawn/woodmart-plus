<?php

defined('ABSPATH') || exit;
?>
<div class="pst-admin-section-grid">
    <section class="pst-admin-card pst-admin-overview-card">
        <span class="pst-admin-card__icon dashicons dashicons-admin-users" aria-hidden="true"></span>
        <div>
            <div class="pst-admin-card__heading">
                <h2><?php esc_html_e('پنل حساب مشتری', 'pixel-store-toolkit'); ?></h2>
                <span class="pst-admin-status<?php echo $accountEnabled ? ' pst-admin-status--active' : ''; ?>">
                    <?php echo $accountEnabled ? esc_html__('فعال', 'pixel-store-toolkit') : esc_html__('غیرفعال', 'pixel-store-toolkit'); ?>
                </span>
            </div>
            <p><?php esc_html_e('رنگ پنل، نمایش سفارش‌های اخیر و تعداد ردیف‌ها را تنظیم کنید.', 'pixel-store-toolkit'); ?></p>
            <a class="pst-admin-link" href="<?php echo esc_url($pageUrl($accountPage)); ?>">
                <?php esc_html_e('تنظیمات حساب مشتری', 'pixel-store-toolkit'); ?>
                <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
            </a>
        </div>
    </section>

    <section class="pst-admin-card pst-admin-overview-card">
        <span class="pst-admin-card__icon dashicons dashicons-grid-view" aria-hidden="true"></span>
        <div>
            <h2><?php esc_html_e('مدیریت ماژول‌ها', 'pixel-store-toolkit'); ?></h2>
            <p><?php esc_html_e('ماژول‌های فروشگاه را از یک صفحه روشن یا خاموش کنید.', 'pixel-store-toolkit'); ?></p>
            <a class="pst-admin-link" href="<?php echo esc_url($pageUrl($modulesPage)); ?>">
                <?php esc_html_e('مشاهدهٔ ماژول‌ها', 'pixel-store-toolkit'); ?>
                <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
            </a>
        </div>
    </section>
</div>
