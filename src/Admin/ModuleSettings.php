<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Admin;

use PixelStoreToolkit\Module;

final class ModuleSettings
{
    private const OPTION = 'pixel_store_toolkit_modules';
    private const PAGE = 'pixel-store-toolkit';

    /** @param list<Module> $modules */
    public function __construct(private array $modules)
    {
    }

    public function register(): void
    {
        add_action('admin_menu', [$this, 'addMenu']);
        add_action('admin_init', [$this, 'registerSetting']);
    }

    public function isEnabled(Module $module): bool
    {
        $settings = get_option(self::OPTION, []);
        $value = is_array($settings) ? ($settings[$module->id()] ?? null) : null;

        if ($value === '1' || $value === '0') {
            return $value === '1';
        }

        return $module->enabledByDefault();
    }

    public function addMenu(): void
    {
        add_submenu_page(
            'woocommerce',
            __('ابزارهای فروشگاه پیکسل', 'pixel-store-toolkit'),
            __('ابزارهای فروشگاه پیکسل', 'pixel-store-toolkit'),
            'manage_options',
            self::PAGE,
            [$this, 'render']
        );
    }

    public function registerSetting(): void
    {
        register_setting(self::PAGE, self::OPTION, [
            'type' => 'array',
            'sanitize_callback' => [$this, 'sanitize'],
            'show_in_rest' => false,
        ]);
    }

    public function sanitize(mixed $input): array
    {
        $saved = get_option(self::OPTION, []);
        $values = is_array($saved) ? $saved : [];

        if (!is_array($input)) {
            return $values;
        }

        foreach ($this->modules as $module) {
            $id = $module->id();
            $value = $input[$id] ?? null;

            if ($value === '1' || $value === '0') {
                $values[$id] = $value;
            }
        }

        return $values;
    }

    public function render(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('ابزارهای فروشگاه پیکسل', 'pixel-store-toolkit'); ?></h1>
            <form method="post" action="<?php echo esc_url(admin_url('options.php')); ?>">
                <?php settings_fields(self::PAGE); ?>
                <fieldset>
                    <legend><?php esc_html_e('ماژول‌های فعال', 'pixel-store-toolkit'); ?></legend>
                    <?php foreach ($this->modules as $module) : ?>
                        <?php $fieldName = self::OPTION . '[' . $module->id() . ']'; ?>
                        <p>
                            <input type="hidden" name="<?php echo esc_attr($fieldName); ?>" value="0">
                            <label>
                                <input type="checkbox" name="<?php echo esc_attr($fieldName); ?>" value="1"
                                    <?php checked($this->isEnabled($module)); ?>>
                                <?php echo esc_html($module->label()); ?>
                            </label>
                        </p>
                    <?php endforeach; ?>
                </fieldset>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
