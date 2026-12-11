<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Admin;

use PixelStoreToolkit\Module;
use PixelStoreToolkit\Modules\CustomerAccount\AccountNavigation;
use PixelStoreToolkit\Modules\CustomerAccount\AccountSettings;

final class AdminMenu
{
    private const PAGE = 'pixel-store-toolkit';
    private const ACCOUNT = 'pixel-store-toolkit-account';
    private const NAVIGATION = 'pixel-store-toolkit-navigation';
    private const MODULES = 'pixel-store-toolkit-modules';
    private const CAPABILITY = 'manage_options';

    private array $screenHooks = [];

    public function __construct(
        private string $pluginFile,
        private ModuleSettings $moduleSettings,
        private Module $account,
        private AccountSettings $accountSettings
    ) {
    }

    public function register(): void
    {
        add_action('admin_menu', [$this, 'addMenu']);
        add_action('admin_init', [$this->moduleSettings, 'registerSetting']);
        add_action('admin_init', [$this->accountSettings, 'register']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueStyles']);
    }

    public function addMenu(): void
    {
        $name = __('ابزارهای فروشگاه پیکسل', 'pixel-store-toolkit');
        $this->screenHooks[] = add_menu_page(
            $name,
            $name,
            self::CAPABILITY,
            self::PAGE,
            [$this, 'renderOverview'],
            'dashicons-grid-view',
            57
        );

        foreach ($this->pages() as $slug => $page) {
            $this->screenHooks[$slug] = add_submenu_page(
                self::PAGE,
                $page['title'],
                $page['title'],
                self::CAPABILITY,
                $slug,
                [$this, $page['callback']]
            );
        }
    }

    public function enqueueStyles(string $hook): void
    {
        if (!in_array($hook, $this->screenHooks, true)) {
            return;
        }

        $asset = 'assets/css/admin.css';
        wp_enqueue_style(
            'pixel-store-toolkit-admin',
            plugins_url($asset, $this->pluginFile),
            ['dashicons'],
            (string) filemtime(dirname($this->pluginFile) . '/' . $asset)
        );

        if ($hook === ($this->screenHooks[self::NAVIGATION] ?? null)) {
            $asset = 'assets/js/account-menu-admin.js';
            wp_enqueue_script(
                'pixel-store-toolkit-navigation-admin',
                plugins_url($asset, $this->pluginFile),
                [],
                (string) filemtime(dirname($this->pluginFile) . '/' . $asset),
                true
            );
        }
    }

    public function renderOverview(): void
    {
        $this->renderPage(self::PAGE);
    }

    public function renderAccount(): void
    {
        $this->renderPage(self::ACCOUNT);
    }

    public function renderModules(): void
    {
        $this->renderPage(self::MODULES);
    }

    public function renderNavigation(): void
    {
        $this->renderPage(self::NAVIGATION);
    }

    private function renderPage(string $slug): void
    {
        if (!current_user_can(self::CAPABILITY)) {
            return;
        }

        $pages = $this->pages();
        $page = $pages[$slug];
        $accountEnabled = $this->moduleSettings->isEnabled($this->account);
        $moduleSettings = $this->moduleSettings;
        $accountOptions = $this->accountSettings->get();
        $menuItems = $slug === self::NAVIGATION ? AccountNavigation::items(null, $accountOptions['navigation']) : [];
        $pageUrl = static fn (string $destination): string => add_query_arg('page', $destination, admin_url('admin.php'));
        $accountPage = self::ACCOUNT;
        $modulesPage = self::MODULES;

        require __DIR__ . '/views/screen.php';
    }

    private function pages(): array
    {
        return [
            self::PAGE => [
                'title' => __('پیشخوان', 'pixel-store-toolkit'),
                'description' => __('حساب مشتری و ماژول‌های فروشگاه را از همین‌جا مدیریت کنید.', 'pixel-store-toolkit'),
                'icon' => 'dashboard',
                'callback' => 'renderOverview',
                'view' => 'overview.php',
            ],
            self::ACCOUNT => [
                'title' => __('حساب مشتری', 'pixel-store-toolkit'),
                'description' => __('ظاهر پنل و تعداد سفارش‌های اخیر قابل‌نمایش را تنظیم کنید.', 'pixel-store-toolkit'),
                'icon' => 'admin-users',
                'callback' => 'renderAccount',
                'view' => 'account.php',
                'form' => 'pst-admin-account-form',
            ],
            self::NAVIGATION => [
                'title' => __('منوهای حساب', 'pixel-store-toolkit'),
                'description' => __('ترتیب لینک‌ها و محل نمایش هرکدام را انتخاب کنید.', 'pixel-store-toolkit'),
                'icon' => 'menu-alt3',
                'callback' => 'renderNavigation',
                'view' => 'account-navigation.php',
                'form' => 'pst-admin-navigation-form',
            ],
            self::MODULES => [
                'title' => __('ماژول‌ها', 'pixel-store-toolkit'),
                'description' => __('قابلیت‌های موردنیاز این فروشگاه را فعال کنید.', 'pixel-store-toolkit'),
                'icon' => 'grid-view',
                'callback' => 'renderModules',
                'view' => 'modules.php',
                'form' => 'pst-admin-modules-form',
            ],
        ];
    }
}
