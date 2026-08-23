<?php
defined('ABSPATH') || exit;

/**
 * Fullmetrix Webhook Sender
 *
 * Queue + flush design: hooks enqueue {entity_type, id} pairs,
 * then the shutdown hook deduplicates and sends one POST per entity.
 * Uses blocking: false for fire-and-forget (no shop slowdown).
 */
class Fullmetrix_Webhook_Sender {

    /** @var array<string, array{type: string, id: int|string}> */
    private static $queue = array();

    /** @var bool */
    private static $shutdown_registered = false;

    public static function init() {
        // Only activate webhooks if first sync is complete
        if (!get_option('fullmetrix_webhooks_enabled')) {
            return;
        }

        $secret = get_option('fullmetrix_connection_secret');
        $code = get_option('fullmetrix_connection_code');
        if (empty($secret) || empty($code)) {
            return;
        }

        // Orders
        add_action('woocommerce_new_order', array(__CLASS__, 'on_order'), 10, 1);
        add_action('woocommerce_update_order', array(__CLASS__, 'on_order'), 10, 1);
        add_action('woocommerce_order_status_changed', array(__CLASS__, 'on_order_status'), 10, 1);

        // Customers
        add_action('profile_update', array(__CLASS__, 'on_customer'), 10, 1);
        add_action('user_register', array(__CLASS__, 'on_customer'), 10, 1);
        add_action('woocommerce_customer_save_address', array(__CLASS__, 'on_customer_address'), 10, 1);

        // Products
        add_action('woocommerce_update_product', array(__CLASS__, 'on_product'), 10, 1);
        add_action('woocommerce_new_product', array(__CLASS__, 'on_product'), 10, 1);
        add_action('woocommerce_update_product_variation', array(__CLASS__, 'on_product'), 10, 1);
        add_action('woocommerce_new_product_variation', array(__CLASS__, 'on_product'), 10, 1);

        // Coupons
        add_action('woocommerce_new_coupon', array(__CLASS__, 'on_coupon'), 10, 1);
        add_action('woocommerce_update_coupon', array(__CLASS__, 'on_coupon'), 10, 1);

        // Refunds
        add_action('woocommerce_order_refunded', array(__CLASS__, 'on_refund'), 10, 2);

        // Categories
        add_action('created_product_cat', array(__CLASS__, 'on_category'), 10, 1);
        add_action('edited_product_cat', array(__CLASS__, 'on_category'), 10, 1);

        // Subscriptions (WooCommerce Subscriptions plugin)
        add_action('woocommerce_subscription_status_updated', array(__CLASS__, 'on_subscription'), 10, 1);
    }

    // ─── Hook callbacks ─────────────────────────────────────────────

    public static function on_order($order_id) {
        self::enqueue('order', $order_id);
    }

    public static function on_order_status($order_id) {
        self::enqueue('order', $order_id);
    }

    public static function on_customer($user_id) {
        self::enqueue('customer', $user_id);
    }

    public static function on_customer_address($user_id) {
        self::enqueue('customer', $user_id);
    }

    public static function on_product($product_id) {
        self::enqueue('product', $product_id);
        $product = function_exists('wc_get_product') ? wc_get_product($product_id) : null;
        if ($product && $product->is_type('variable')) {
            foreach ($product->get_children() as $variation_id) {
                self::enqueue('product', $variation_id);
            }
        }
    }

    public static function on_coupon($coupon_id) {
        self::enqueue('coupon', $coupon_id);
    }

    public static function on_refund($order_id, $refund_id) {
        self::enqueue('refund', $refund_id);
    }

    public static function on_category($term_id) {
        self::enqueue('category', $term_id);
    }

    public static function on_subscription($subscription) {
        $sub_id = is_object($subscription) ? $subscription->get_id() : $subscription;
        self::enqueue('subscription', $sub_id);
    }

    // ─── Queue management ───────────────────────────────────────────

    public static function enqueue($entity_type, $id) {
        $key = $entity_type . ':' . $id;
        self::$queue[$key] = array(
            'type' => $entity_type,
            'id' => $id,
        );

        if (!self::$shutdown_registered) {
            add_action('shutdown', array(__CLASS__, 'flush_queue'));
            self::$shutdown_registered = true;
        }
    }

    public static function flush_queue() {
        if (empty(self::$queue)) {
            return;
        }

        $secret = get_option('fullmetrix_connection_secret');
        $code = get_option('fullmetrix_connection_code');
        if (empty($secret) || empty($code)) {
            return;
        }

        $exporter = new Fullmetrix_Fast_Stream_Exporter();
        $api_url = str_replace('/api/plugin', '/api/webhooks/ecommerce', FULLMETRIX_API_BASE);

        // Build summary for logging
        $webhook_summary = array();
        foreach (self::$queue as $entry) {
            $t = $entry['type'];
            $webhook_summary[$t] = isset($webhook_summary[$t]) ? $webhook_summary[$t] + 1 : 1;
        }
        /* translators: %d: number of webhooks */

        foreach (self::$queue as $entry) {
            $data = $exporter->format_single_entity($entry['type'], $entry['id']);
            if ($data === null) {
                continue;
            }

            $payload = wp_json_encode(array(
                'event' => $entry['type'] . '.updated',
                'entity_type' => $entry['type'],
                'data' => $data,
                'plugin_version' => FULLMETRIX_VERSION,
                'timestamp' => round(microtime(true) * 1000),
            ));

            if ($payload === false) {
                continue;
            }

            $headers = Fullmetrix_Security::create_signed_headers($secret, $code, $payload);

            wp_remote_post($api_url, array(
                'headers' => array_merge($headers, array(
                    'Content-Type' => 'application/json',
                )),
                'body' => $payload,
                'timeout' => 5,
                'blocking' => false,
                'sslverify' => true,
            ));
        }

        self::$queue = array();
    }
}
