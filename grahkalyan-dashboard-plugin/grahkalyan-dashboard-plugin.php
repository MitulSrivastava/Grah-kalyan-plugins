<?php
/**
 * Plugin Name: Grah Kalyan Dashboard UI
 * Description: Premium dashboard redesign for the logged-in WooCommerce My Account page.
 * Version: 1.1.0
 * Author: Mitul
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Enqueue Dashboard UI Assets
 */
function gk_dashboard_enqueue_assets() {
    if ( class_exists( 'WooCommerce' ) && is_account_page() && is_user_logged_in() ) {
        wp_enqueue_style(
            'gk-dashboard-style',
            plugin_dir_url( __FILE__ ) . 'assets/dashboard.css',
            array(),
            time() // Cache buster for development
        );
    }
}
add_action( 'wp_enqueue_scripts', 'gk_dashboard_enqueue_assets', 99 );

/**
 * Customize WooCommerce Account Menu Items
 */
function gk_custom_my_account_menu_items( $items ) {
    // Rename 'orders' to 'Rituals/Bookings'
    if ( isset( $items['orders'] ) ) {
        $items['orders'] = 'Rituals/Bookings';
    }

    // Remove 'downloads' and 'edit-address'
    unset( $items['downloads'] );
    unset( $items['edit-address'] );

    return $items;
}
add_filter( 'woocommerce_account_menu_items', 'gk_custom_my_account_menu_items', 99 );

/**
 * Add Spiritual Touch USP
 */
function gk_add_spiritual_touch_usp() {
    echo '<div class="gk-spiritual-usp">🙏 Manage your Sankalps and bookings here</div>';
}
add_action( 'woocommerce_before_my_account', 'gk_add_spiritual_touch_usp', 10 );


