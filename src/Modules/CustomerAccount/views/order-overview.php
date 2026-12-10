<?php

use PixelStoreToolkit\Modules\CustomerAccount\AccountOrders;

defined('ABSPATH') || exit;

$status = $order->get_status();
$orderNumber = sprintf(
    /* translators: %s: customer-facing order number. */
    __('سفارش %s', 'pixel-store-toolkit'),
    $order->get_order_number()
);
?>
<section class="pst-account-order-overview">
    <header>
        <div class="pst-account-order-overview__title">
            <span class="pst-account-symbol dashicons dashicons-clipboard" aria-hidden="true"></span>
            <div>
                <h2><?php echo esc_html($orderNumber); ?></h2>
                <span class="pst-account-orders__status pst-account-orders__status--<?php echo esc_attr(AccountOrders::statusTone($status)); ?>">
                    <?php echo esc_html(wc_get_order_status_name($status)); ?>
                </span>
            </div>
        </div>
        <?php if (isset(wc_get_account_menu_items()['orders'])) : ?>
            <a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>"><?php esc_html_e('بازگشت به سفارش‌ها', 'pixel-store-toolkit'); ?></a>
        <?php endif; ?>
    </header>
    <dl>
        <div><dt><?php esc_html_e('تعداد کالا', 'pixel-store-toolkit'); ?></dt><dd><?php echo esc_html(number_format_i18n($order->get_item_count())); ?></dd></div>
        <div><dt><?php esc_html_e('مبلغ سفارش', 'pixel-store-toolkit'); ?></dt><dd><?php echo wp_kses_post($order->get_formatted_order_total()); ?></dd></div>
        <?php if ($order->get_payment_method_title()) : ?>
            <div><dt><?php esc_html_e('روش پرداخت', 'pixel-store-toolkit'); ?></dt><dd><?php echo esc_html($order->get_payment_method_title()); ?></dd></div>
        <?php endif; ?>
    </dl>
</section>
