<?php
defined('ABSPATH') || exit;

class Fullmetrix_Checkout_Consent {

    const ORDER_META_KEY = '_fullmetrix_marketing_opt_in_consent';
    const FIELD_NAME = 'fullmetrix_marketing_consent';

    public static function init() {
        add_action('woocommerce_after_checkout_billing_form', array(__CLASS__, 'render_field'));
        add_action('woocommerce_checkout_update_order_meta', array(__CLASS__, 'save_consent'), 10, 2);
    }

    public static function get_config() {
        $config = Fullmetrix_Connector::get_cached_config();
        if (!is_array($config) || empty($config['checkoutConsent'])) {
            return null;
        }
        $cc = $config['checkoutConsent'];
        if (empty($cc['label'])) {
            return null;
        }
        return $cc;
    }

    public static function render_field($checkout) {
        $cfg = self::get_config();
        if (!$cfg) {
            return;
        }

        $default_checked = !empty($cfg['defaultChecked']);
        $current = $checkout->get_value(self::FIELD_NAME);
        $value = $current === null || $current === '' ? ($default_checked ? 1 : 0) : intval($current);

        woocommerce_form_field(
            self::FIELD_NAME,
            array(
                'type' => 'checkbox',
                'class' => array('fullmetrix-checkout-consent'),
                'label' => $cfg['label'],
                'required' => false,
                'default' => $default_checked ? 1 : 0,
            ),
            $value
        );
    }

    public static function save_consent($order_id, $data = array()) {
        $cfg = self::get_config();
        if (!$cfg) {
            return;
        }

        // phpcs:disable WordPress.Security.NonceVerification.Missing
        $consent = isset($_POST[self::FIELD_NAME]) && !empty($_POST[self::FIELD_NAME]);
        // phpcs:enable

        $order = wc_get_order($order_id);
        if (!$order) {
            return;
        }

        $order->update_meta_data(self::ORDER_META_KEY, $consent ? 'yes' : 'no');
        $order->update_meta_data('_fullmetrix_consent_channels', is_array($cfg['channels']) ? implode(',', $cfg['channels']) : '');
        $order->save();

        $email = $order->get_billing_email();
        $phone = $order->get_billing_phone();
        if (empty($email) && empty($phone)) {
            return;
        }

        self::forward_consent($email, $phone, $consent, $cfg['channels'] ?? array());
    }

    public static function forward_consent($email, $phone, $consent, $channels) {
        $code = get_option('fullmetrix_connection_code', '');
        if (empty($code)) {
            return;
        }

        $api_origin = rtrim(str_replace('/api/plugin', '', FULLMETRIX_API_BASE), '/');
        $endpoint = $api_origin . '/api/checkout-consent';

        $payload = array(
            'key' => $code,
            'consent' => (bool) $consent,
            'channels' => is_array($channels) ? $channels : array(),
            'pageUrl' => home_url(add_query_arg(array(), $GLOBALS['wp']->request ?? '')),
        );
        if (!empty($email)) {
            $payload['email'] = $email;
        }
        if (!empty($phone)) {
            $payload['phone'] = $phone;
        }

        wp_remote_post($endpoint, array(
            'headers' => array('Content-Type' => 'application/json'),
            'body' => wp_json_encode($payload),
            'timeout' => 3,
            'blocking' => false,
            'sslverify' => true,
        ));
    }
}
