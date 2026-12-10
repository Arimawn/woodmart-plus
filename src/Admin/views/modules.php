<?php

use PixelStoreToolkit\Admin\ModuleSettings;

defined('ABSPATH') || exit;
settings_errors();
?>
<form class="pst-admin-form" method="post" action="<?php echo esc_url(admin_url('options.php')); ?>">
    <?php settings_fields(ModuleSettings::GROUP); ?>
    <fieldset class="pst-admin-card pst-admin-settings">
        <legend class="screen-reader-text"><?php esc_html_e('فعال‌سازی ماژول‌ها', 'pixel-store-toolkit'); ?></legend>
        <div class="pst-admin-settings__header">
            <h2><?php esc_html_e('فعال‌سازی ماژول‌ها', 'pixel-store-toolkit'); ?></h2>
        </div>
        <?php foreach ($moduleSettings->modules() as $module) : ?>
            <?php
            $name = ModuleSettings::OPTION . '[' . $module->id() . ']';
            $enabled = $moduleSettings->isEnabled($module);
            ?>
            <label class="pst-admin-field">
                <span class="pst-admin-field__text">
                    <strong><?php echo esc_html($module->label()); ?></strong>
                    <span><?php esc_html_e('ماژول روشن از درخواست بعدی در فروشگاه بارگذاری می‌شود.', 'pixel-store-toolkit'); ?></span>
                </span>
                <span class="pst-admin-field__control">
                    <input type="hidden" name="<?php echo esc_attr($name); ?>" value="0">
                    <input class="pst-admin-switch" type="checkbox" name="<?php echo esc_attr($name); ?>" value="1" <?php checked($enabled); ?>>
                </span>
            </label>
        <?php endforeach; ?>
        <div class="pst-admin-form__actions">
            <?php submit_button(__('ذخیرهٔ تغییرات', 'pixel-store-toolkit'), 'primary pst-admin-save', 'submit', false); ?>
        </div>
    </fieldset>
</form>
