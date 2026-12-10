<?php

defined('ABSPATH') || exit;
?>
<div class="wrap pst-admin">
    <header class="pst-admin-header">
        <div class="pst-admin-header__icon" aria-hidden="true"><span class="dashicons dashicons-grid-view"></span></div>
        <div>
            <p class="pst-admin-header__name"><?php esc_html_e('ابزارهای فروشگاه پیکسل', 'pixel-store-toolkit'); ?></p>
            <h1><?php echo esc_html($page['title']); ?></h1>
            <p><?php echo esc_html($page['description']); ?></p>
        </div>
    </header>

    <nav class="pst-admin-tabs" aria-label="<?php esc_attr_e('بخش‌های تنظیمات افزونه', 'pixel-store-toolkit'); ?>">
        <?php foreach ($pages as $tabSlug => $tab) : ?>
            <a href="<?php echo esc_url($pageUrl($tabSlug)); ?>"<?php echo $slug === $tabSlug ? ' aria-current="page"' : ''; ?>>
                <span class="dashicons dashicons-<?php echo esc_attr($tab['icon']); ?>" aria-hidden="true"></span>
                <?php echo esc_html($tab['title']); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php require __DIR__ . '/' . $page['view']; ?>
</div>
