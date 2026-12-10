<?php

defined('ABSPATH') || exit;
?>
<section class="pst-account-orders">
    <header class="pst-account-orders__header">
        <h2><?php esc_html_e('آخرین سفارش‌ها', 'pixel-store-toolkit'); ?></h2>
        <a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>">
            <?php esc_html_e('همهٔ سفارش‌ها', 'pixel-store-toolkit'); ?>
            <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
        </a>
    </header>
    <?php if (!$orders) : ?>
        <p class="pst-account-orders__empty">
            <?php esc_html_e('هنوز سفارشی برای این حساب ثبت نشده است.', 'pixel-store-toolkit'); ?>
        </p>
    <?php else : ?>
        <ul class="pst-account-orders__list">
            <?php foreach ($orders as $order) : ?>
                <?php
                $date = $order->get_date_created();
                $status = $order->get_status();
                $tone = match ($status) {
                    'completed' => 'success',
                    'pending', 'on-hold' => 'pending',
                    'failed', 'cancelled' => 'error',
                    default => 'neutral',
                };
                ?>
                <li class="pst-account-orders__item">
                    <a class="pst-account-orders__number" href="<?php echo esc_url($order->get_view_order_url()); ?>">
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
                    <span class="pst-account-orders__status pst-account-orders__status--<?php echo esc_attr($tone); ?>">
                        <?php echo esc_html(wc_get_order_status_name($status)); ?>
                    </span>
                    <span class="pst-account-orders__total"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
