<?php

defined('ABSPATH') || exit;

if (!class_exists('Fullmetrix_Gift_Coupon')) {

    final class Fullmetrix_Gift_Coupon {

        const META_KEY = '_fullmetrix_gift_product';
        const CART_ITEM_FLAG = '_fullmetrix_gift_added';

        public static function init() {
            add_action('woocommerce_applied_coupon', array(__CLASS__, 'on_coupon_applied'), 20, 1);
            add_action('woocommerce_removed_coupon', array(__CLASS__, 'on_coupon_removed'), 20, 1);
        }

        public static function on_coupon_applied($coupon_code) {
            try {
                if (!is_string($coupon_code) || $coupon_code === '') {
                    return;
                }

                if (!function_exists('WC') || !WC() || !WC()->cart) {
                    return;
                }

                if (!class_exists('WC_Coupon')) {
                    return;
                }

                $coupon = new WC_Coupon($coupon_code);
                if (!$coupon->get_id()) {
                    return;
                }

                $gift_id = (int) $coupon->get_meta(self::META_KEY);
                if ($gift_id <= 0) {
                    return;
                }

                $product = function_exists('wc_get_product') ? wc_get_product($gift_id) : null;
                if (!$product) {
                    return;
                }

                if (method_exists($product, 'is_purchasable') && !$product->is_purchasable()) {
                    return;
                }

                $cart = WC()->cart;
                $items = $cart->get_cart();

                foreach ($items as $item) {
                    $item_product_id = isset($item['product_id']) ? (int) $item['product_id'] : 0;
                    $item_variation_id = isset($item['variation_id']) ? (int) $item['variation_id'] : 0;
                    if ($item_product_id === $gift_id || $item_variation_id === $gift_id) {
                        return;
                    }
                }

                $cart_item_data = array(self::CART_ITEM_FLAG => true);
                if (method_exists($product, 'is_type') && $product->is_type('variation')) {
                    $parent_id = method_exists($product, 'get_parent_id') ? (int) $product->get_parent_id() : 0;
                    if ($parent_id <= 0) {
                        return;
                    }
                    $variation_attrs = method_exists($product, 'get_variation_attributes')
                        ? $product->get_variation_attributes()
                        : array();
                    $cart->add_to_cart($parent_id, 1, $gift_id, $variation_attrs, $cart_item_data);
                } else {
                    $cart->add_to_cart($gift_id, 1, 0, array(), $cart_item_data);
                }
            } catch (\Throwable $e) {
                if (class_exists('Fullmetrix_Logger')) {
                    Fullmetrix_Logger::log('gift_coupon_apply_error', $e->getMessage());
                }
            }
        }

        public static function on_coupon_removed($coupon_code) {
            try {
                if (!is_string($coupon_code) || $coupon_code === '') {
                    return;
                }

                if (!function_exists('WC') || !WC() || !WC()->cart) {
                    return;
                }

                if (!class_exists('WC_Coupon')) {
                    return;
                }

                $coupon = new WC_Coupon($coupon_code);
                if (!$coupon->get_id()) {
                    return;
                }

                $gift_id = (int) $coupon->get_meta(self::META_KEY);
                if ($gift_id <= 0) {
                    return;
                }

                $cart = WC()->cart;
                $items = $cart->get_cart();

                foreach ($items as $cart_item_key => $item) {
                    if (empty($item[self::CART_ITEM_FLAG])) {
                        continue;
                    }
                    $item_product_id = isset($item['product_id']) ? (int) $item['product_id'] : 0;
                    $item_variation_id = isset($item['variation_id']) ? (int) $item['variation_id'] : 0;
                    if ($item_product_id === $gift_id || $item_variation_id === $gift_id) {
                        $cart->remove_cart_item($cart_item_key);
                        break;
                    }
                }
            } catch (\Throwable $e) {
                if (class_exists('Fullmetrix_Logger')) {
                    Fullmetrix_Logger::log('gift_coupon_remove_error', $e->getMessage());
                }
            }
        }
    }
}
