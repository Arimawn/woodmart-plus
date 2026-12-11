<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Modules\CustomerAccount;

use WP_HTML_Tag_Processor;

final class WoodMartHeaderMenu
{
    public function __construct(private AccountSettings $settings)
    {
    }

    public function register(): void
    {
        add_filter('woodmart_get_header_links', [$this, 'accountLinks'], 20);
    }

    public function accountLinks(array $links): array
    {
        $dropdown = $links['my-account']['dropdown'] ?? '';
        if (!is_user_logged_in() || !is_string($dropdown) || $dropdown === '') {
            return $links;
        }

        $preferences = $this->settings->get()['navigation'];
        if (!$preferences || !class_exists(WP_HTML_Tag_Processor::class)) {
            return $links;
        }

        $wrapper = new WP_HTML_Tag_Processor($dropdown);
        if (!$wrapper->next_tag(['tag_name' => 'DIV', 'class_name' => 'wd-dropdown-my-account'])) {
            return $links;
        }

        $items = AccountNavigation::items('header', $preferences);
        if (!$items) {
            $links['my-account']['dropdown'] = '';
            return $links;
        }

        $current = is_account_page() ? AccountNavigation::activeItem($items) : '';
        $classes = (string) $wrapper->get_attribute('class');
        ob_start();
        require __DIR__ . '/views/header-menu.php';
        $links['my-account']['dropdown'] = ob_get_clean();

        return $links;
    }
}
