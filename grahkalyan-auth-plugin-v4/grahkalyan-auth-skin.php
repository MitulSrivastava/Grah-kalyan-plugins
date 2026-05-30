<?php
/**
 * Plugin Name:       Grah Kalyan — Auth Page Skin (v4)
 * Plugin URI:        https://grahkalyan.com/
 * Description:       Premium split-card brand skin for the WooCommerce My Account login/register page. Pill tabs switch between Login & Register. Zero form-DOM rewriting (no fighting XooWL).
 * Version:           1.0.11
 * Author:            Grah Kalyan
 * Text Domain:       gk-auth-skin-v4
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'GK_AUTH_V4_VERSION', '1.0.11' );
define( 'GK_AUTH_V4_URL',     plugin_dir_url( __FILE__ ) );

/**
 * Logo URL — change here if logo moves.
 */
define( 'GK_AUTH_V4_LOGO', 'https://grahkalyan.com/wp-content/uploads/2026/04/Logomark-Grah-Kalyan.png' );

/**
 * Enqueue assets only on My Account page for guests.
 */
add_action( 'wp_enqueue_scripts', function() {
    if ( ! function_exists( 'is_account_page' ) ) return;
    if ( ! is_account_page() || is_user_logged_in() ) return;

    wp_enqueue_style(
        'gk-auth-v4',
        GK_AUTH_V4_URL . 'assets/auth-skin.css',
        array(),
        GK_AUTH_V4_VERSION
    );

    wp_enqueue_script(
        'gk-auth-v4',
        GK_AUTH_V4_URL . 'assets/auth-skin.js',
        array(),
        GK_AUTH_V4_VERSION,
        true
    );

    // Pass logo URL to JS
    wp_add_inline_script(
        'gk-auth-v4',
        'window.GK_AUTH_V4_LOGO = ' . wp_json_encode( GK_AUTH_V4_LOGO ) . ';',
        'before'
    );
}, 20 );

/**
 * Add a marker class to <body> for highest CSS specificity.
 */
add_filter( 'body_class', function( $classes ) {
    if ( ! function_exists( 'is_account_page' ) ) return $classes;
    if ( is_account_page() && ! is_user_logged_in() ) {
        $classes[] = 'gk-auth-v4';
    }
    return $classes;
});

/**
 * Print critical inline CSS in <head> EARLY so the cream background is set
 * before any theme stylesheet can apply a white body / wrapper bg.
 */
add_action( 'wp_head', function() {
    if ( ! function_exists( 'is_account_page' ) ) return;
    if ( ! is_account_page() || is_user_logged_in() ) return;
    ?>
    <style id="gk-auth-v4-critical">
        /* ── Zero margins / padding on ALL wrapper layers ── */
        html, body.gk-auth-v4 {
            margin: 0 !important;
            padding: 0 !important;
            background: #FFF9F0 !important;
            background-color: #FFF9F0 !important;
            min-height: 100vh;
        }
        body.gk-auth-v4 #page,
        body.gk-auth-v4 #content,
        body.gk-auth-v4 #primary,
        body.gk-auth-v4 .site,
        body.gk-auth-v4 .ast-container,
        body.gk-auth-v4 .ast-container-fluid,
        body.gk-auth-v4 .site-content,
        body.gk-auth-v4 .entry-content,
        body.gk-auth-v4 .ast-article-single,
        body.gk-auth-v4 main,
        body.gk-auth-v4 #main,
        body.gk-auth-v4 article,
        body.gk-auth-v4 .woocommerce,
        body.gk-auth-v4 .ast-separate-container .ast-article-post,
        body.gk-auth-v4 .ast-separate-container .ast-article-single {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            float: none !important;
            background: #FFF9F0 !important;
            background-color: #FFF9F0 !important;
            border: none !important;
            box-shadow: none !important;
        }
        /* ── Hide theme chrome ── */
        body.gk-auth-v4 header.site-header,
        body.gk-auth-v4 #masthead,
        body.gk-auth-v4 .ast-site-header-wrap,
        body.gk-auth-v4 .main-navigation,
        body.gk-auth-v4 nav.navigation,
        body.gk-auth-v4 footer.site-footer,
        body.gk-auth-v4 #colophon,
        body.gk-auth-v4 .ast-above-header,
        body.gk-auth-v4 .ast-below-header,
        body.gk-auth-v4 .ast-breadcrumbs-wrap,
        body.gk-auth-v4 .woocommerce-breadcrumb,
        body.gk-auth-v4 .ast-the-title-bar,
        body.gk-auth-v4 .ast-post-title-bar,
        body.gk-auth-v4 .ast-title-bar-wrap,
        body.gk-auth-v4 .entry-header,
        body.gk-auth-v4 .page-header,
        body.gk-auth-v4 .ast-page-header-wrap,
        body.gk-auth-v4 h1.entry-title,
        body.gk-auth-v4 h1.page-title,
        body.gk-auth-v4 .entry-title,
        body.gk-auth-v4 .page-title,
        body.gk-auth-v4 article > header,
        body.gk-auth-v4 .ast-single-post-title-area,
        body.gk-auth-v4 .woocommerce-MyAccount-content > h1,
        body.gk-auth-v4 .woocommerce-MyAccount-content > h2,
        body.gk-auth-v4 .woocommerce-MyAccount-content > p:not(.gk-sk-subheading),
        body.gk-auth-v4 .woocommerce-MyAccount-content > hr,
        body.gk-auth-v4 .woocommerce > h1,
        body.gk-auth-v4 .woocommerce > h2,
        body.gk-auth-v4 .woocommerce > p,
        body.gk-auth-v4 .woocommerce > hr,
        body.gk-auth-v4 .entry-content > h1,
        body.gk-auth-v4 .entry-content > h2,
        body.gk-auth-v4 .entry-content > p:not(.gk-sk-subheading),
        body.gk-auth-v4 .entry-content > hr {
            display: none !important;
        }
    </style>
    <?php
}, 1 );
