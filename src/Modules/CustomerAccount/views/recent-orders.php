<?php

defined('ABSPATH') || exit;
?>
<section class="pst-account-orders">
    <header class="pst-account-orders__header">
        <h2><?php esc_html_e('آخرین سفارش‌ها', 'pixel-store-toolkit'); ?></h2>
        <a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>">
            <?php esc_html_e('همهٔ سفارش‌ها', 'pixel-store-toolkit'); ?>
        </a>
    </header>
    <?php if (!$orders) : ?>
        <p class="pst-account-orders__empty">
            <?php esc_html_e('هنوز سفارشی برای این حساب ثبت نشده است.', 'pixel-store-toolkit'); ?>
        </p>
    <?php else : ?>
        <ul class="pst-account-orders__list">
            <?php foreach ($orders as $order) : ?>
                <?php $date = $order->get_date_created(); ?>
                <li class="pst-account-orders__item">
                    <a href="<?php echo esc_url($order->get_view_order_url()); ?>">
                        <?php
                        /* translators: %s: customer-facing order number. */
                        echo esc_html(sprintf(__('سفارش %s', 'pixel-store-toolkit'), $order->get_order_number()));
                        ?>
                    </a>
                    <?php if ($date) : ?>
                        <time datetime="<?php echo esc_attr($date->date(DATE_ATOM)); ?>">
                            <?php echo esc_html(wc_format_datetime($date)); ?>
                        </time>
                    <?php endif; ?>
                    <span><?php echo esc_html(wc_get_order_status_name($order->get_status())); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
