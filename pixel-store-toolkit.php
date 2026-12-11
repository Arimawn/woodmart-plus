<?php
/**
 * Plugin Name: Pixel Store Toolkit
 * Description: Optional store modules for WooCommerce.
 * Version: 0.3.1
 * Requires PHP: 8.0
 * Requires Plugins: woocommerce
 * Update URI: false
 * Text Domain: pixel-store-toolkit
 */

declare(strict_types=1);

use Automattic\WooCommerce\Utilities\FeaturesUtil;

defined('ABSPATH') || exit;

if (PHP_VERSION_ID < 80000) {
    return;
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'PixelStoreToolkit\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));

    if (!preg_match('/\A[A-Za-z][A-Za-z0-9]*(?:\\\\[A-Za-z][A-Za-z0-9]*)*\z/', $relativeClass)) {
        return;
    }

    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

add_action('before_woocommerce_init', static function (): void {
    if (class_exists(FeaturesUtil::class)) {
        FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});

add_action('plugins_loaded', static function (): void {
    (new PixelStoreToolkit\Plugin(__FILE__))->boot();
}, 20);
