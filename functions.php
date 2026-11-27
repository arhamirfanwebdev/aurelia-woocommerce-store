<?php
/**
 * Aurelia Living WooCommerce Theme Functions
 * Security-hardened & Performance-tuned
 */
defined('ABSPATH') || exit;

// Disable XML-RPC to prevent brute-force & DDoS amplification
add_filter('xmlrpc_enabled', '__return_false');

// Enqueue custom storefront assets
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('aurelia-storefront', get_stylesheet_directory_uri() . '/assets/css/storefront.css', [], '1.2.0');
    wp_enqueue_script('aurelia-ajax-cart', get_stylesheet_directory_uri() . '/assets/js/ajax-cart.js', ['jquery'], '1.2.0', true);
    wp_localize_script('aurelia-ajax-cart', 'aureliaCart', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('aurelia_cart_nonce'),
    ]);
});

// Secure AJAX Add-to-Cart Handler
add_action('wp_ajax_aurelia_add_to_cart', 'aurelia_handle_ajax_cart');
add_action('wp_ajax_nopriv_aurelia_add_to_cart', 'aurelia_handle_ajax_cart');

function aurelia_handle_ajax_cart() {
    check_ajax_referer('aurelia_cart_nonce', 'nonce');

    $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
    $quantity   = isset($_POST['quantity']) ? max(1, absint($_POST['quantity'])) : 1;

    if (!$product_id || !function_exists('WC')) {
        wp_send_json_error(['message' => 'Invalid product request.'], 400);
    }

    $added = WC()->cart->add_to_cart($product_id, $quantity);
    if ($added) {
        wp_send_json_success([
            'cart_count' => WC()->cart->get_cart_contents_count(),
            'cart_total' => WC()->cart->get_cart_total(),
        ]);
    }
    wp_send_json_error(['message' => 'Could not add item to cart.'], 422);
}
