<?php

defined('ABSPATH') || exit;
?>
<div class="wrap pst-admin<?php echo $page['view'] === 'account-navigation.php' ? ' pst-admin--navigation' : ''; ?>">
    <aside class="pst-admin-sidebar">
        <div class="pst-admin-brand">
            <span class="pst-admin-brand__mark dashicons dashicons-grid-view" aria-hidden="true"></span>
            <strong><?php esc_html_e('ابزارهای فروشگاه پیکسل', 'pixel-store-toolkit'); ?></strong>
        </div>
        <nav class="pst-admin-tabs" aria-label="<?php esc_attr_e('بخش‌های تنظیمات افزونه', 'pixel-store-toolkit'); ?>">
            <?php foreach ($pages as $tabSlug => $tab) : ?>
                <a href="<?php echo esc_url($pageUrl($tabSlug)); ?>"<?php echo $slug === $tabSlug ? ' aria-current="page"' : ''; ?>>
                    <span class="dashicons dashicons-<?php echo esc_attr($tab['icon']); ?>" aria-hidden="true"></span>
                    <span><?php echo esc_html($tab['title']); ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>
    <div class="pst-admin-main">
        <header class="pst-admin-header">
            <div class="pst-admin-header__title">
                <span class="pst-admin-card__icon dashicons dashicons-<?php echo esc_attr($page['icon']); ?>" aria-hidden="true"></span>
                <div>
                    <h1><?php echo esc_html($page['title']); ?></h1>
                    <p><?php echo esc_html($page['description']); ?></p>
                </div>
            </div>
            <?php if (isset($page['form'])) : ?>
                <div class="pst-admin-header__action">
                    <button class="button button-primary pst-admin-save" type="submit"
                        form="<?php echo esc_attr($page['form']); ?>">
                        <?php esc_html_e('ذخیرهٔ تغییرات', 'pixel-store-toolkit'); ?>
                    </button>
                </div>
            <?php endif; ?>
        </header>
        <?php require __DIR__ . '/' . $page['view']; ?>
    </div>
</div>
