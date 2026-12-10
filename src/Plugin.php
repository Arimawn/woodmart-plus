<?php

declare(strict_types=1);

namespace PixelStoreToolkit;

use PixelStoreToolkit\Admin\AdminMenu;
use PixelStoreToolkit\Admin\ModuleSettings;
use PixelStoreToolkit\Modules\CustomerAccount\AccountSettings;
use PixelStoreToolkit\Modules\CustomerAccount\CustomerAccount;

final class Plugin
{
    public function __construct(private string $pluginFile)
    {
    }

    public function boot(): void
    {
        if (!class_exists(\WooCommerce::class, false)) {
            add_action('admin_notices', [$this, 'showDependencyNotice']);
            return;
        }

        $accountSettings = new AccountSettings();
        $account = new CustomerAccount($this->pluginFile, $accountSettings);
        $modules = [$account];
        $settings = new ModuleSettings($modules);

        if (is_admin()) {
            (new AdminMenu($this->pluginFile, $settings, $account, $accountSettings))->register();
        }

        foreach ($modules as $module) {
            if ($settings->isEnabled($module)) {
                $module->register();
            }
        }
    }

    public function showDependencyNotice(): void
    {
        if (!current_user_can('activate_plugins')) {
            return;
        }

        echo '<div class="notice notice-warning"><p>';
        esc_html_e('برای اجرای ابزارهای فروشگاه پیکسل، ووکامرس را فعال کنید.', 'pixel-store-toolkit');
        echo '</p></div>';
    }
}
