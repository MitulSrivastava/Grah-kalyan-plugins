<?php
/**
 * Plugin Name: GK Premium FAQ Sections
 * Description: Premium, mobile-first FAQ accordion for WooCommerce product pages inspired by modern app UI.
 * Version: 1.5.0
 * Author: Grah Kalyan
 * Text Domain: gk-premium-faq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'GK_FAQ_VERSION', '1.5.0' );
define( 'GK_FAQ_PATH', plugin_dir_path( __FILE__ ) );
define( 'GK_FAQ_URL', plugin_dir_url( __FILE__ ) );

function gk_premium_faq_init() {
    if ( is_admin() ) {
        require_once GK_FAQ_PATH . 'includes/class-gk-faq-settings.php';
        new GK_FAQ_Settings();
    }

    require_once GK_FAQ_PATH . 'includes/class-gk-faq-frontend.php';

    add_action( 'elementor/widgets/register', function( $widgets_manager ) {
        require_once GK_FAQ_PATH . 'includes/class-gk-faq-elementor-widget.php';
        $widgets_manager->register( new \GK_FAQ_Elementor_Widget() );
    } );
}
add_action( 'plugins_loaded', 'gk_premium_faq_init' );
