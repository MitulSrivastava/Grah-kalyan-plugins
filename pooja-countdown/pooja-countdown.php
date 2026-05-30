<?php
/**
 * Plugin Name:       Pooja Countdown
 * Plugin URI:        https://example.com/pooja-countdown
 * Description:       Per-post countdown timer for Pooja bookings. Registers an ACF date field on posts and renders a live countdown via Elementor HTML widgets.
 * Version:           1.0.1
 * Author:            Grah Kalyan
 * Author URI:        https://grahkalyan.com/
 * License:           GPL-2.0-or-later
 * Text Domain:       pooja-countdown
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'POOJA_COUNTDOWN_VERSION', '1.0.1' );
define( 'POOJA_COUNTDOWN_FILE', __FILE__ );
define( 'POOJA_COUNTDOWN_DIR', plugin_dir_path( __FILE__ ) );
define( 'POOJA_COUNTDOWN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Decide which post type the field group should attach to.
 * Prefers "pooja" if it exists, otherwise falls back to standard "post".
 */
function pooja_countdown_target_post_type() {
    return post_type_exists( 'pooja' ) ? 'pooja' : 'post';
}

/**
 * Bootstrap — only run if ACF (free or pro) is active.
 */
function pooja_countdown_init() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        add_action( 'admin_notices', 'pooja_countdown_acf_missing_notice' );
        return;
    }

    require_once POOJA_COUNTDOWN_DIR . 'includes/acf-fields.php';
}
add_action( 'init', 'pooja_countdown_init', 20 );

/**
 * Admin notice when ACF (free or pro) isn't active.
 */
function pooja_countdown_acf_missing_notice() {
    if ( ! current_user_can( 'activate_plugins' ) ) {
        return;
    }
    echo '<div class="notice notice-error"><p><strong>'
        . esc_html__( 'Pooja Countdown', 'pooja-countdown' )
        . '</strong> '
        . esc_html__( 'requires Advanced Custom Fields (ACF) — free or pro — to be installed and active.', 'pooja-countdown' )
        . '</p></div>';
}

/**
 * Enqueue countdown CSS + JS only on singular post pages of the target type.
 */
function pooja_countdown_enqueue_assets() {
    // Load on any singular page — let JS handle gracefully if no date is set
    if ( ! is_singular() ) {
        return;
    }

    wp_enqueue_style(
        'pooja-countdown',
        POOJA_COUNTDOWN_URL . 'assets/countdown.css',
        array(),
        POOJA_COUNTDOWN_VERSION
    );

    wp_enqueue_script(
        'pooja-countdown',
        POOJA_COUNTDOWN_URL . 'assets/countdown.js',
        array(),
        POOJA_COUNTDOWN_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'pooja_countdown_enqueue_assets' );

/**
 * Inject the ACF date value for the current post into a hidden #countdown-date
 * element via wp_footer, so Elementor HTML widgets only need static markup.
 *
 * Uses json_encode to safely pass the raw stored value to the DOM.
 */
function pooja_countdown_inject_date() {
    // Inject on any singular page — not limited to one post type
    if ( ! is_singular() ) {
        return;
    }
    if ( ! function_exists( 'get_field' ) ) {
        return;
    }

    $raw = get_field( 'countdown_datetime', get_the_ID(), false );

    // Some ACF versions/return formats wrap the value in an array with a "timestamp" key.
    if ( is_array( $raw ) ) {
        if ( isset( $raw['timestamp'] ) ) {
            $raw = $raw['timestamp'];
        } elseif ( isset( $raw['date'] ) ) {
            $raw = $raw['date'];
        } else {
            $raw = '';
        }
    }

    if ( empty( $raw ) ) {
        return;
    }

    $value = is_string( $raw ) ? $raw : (string) $raw;
    ?>
    <script id="pooja-countdown-data">
    (function(){
        var v = <?php echo wp_json_encode( $value ); ?>;
        function place() {
            var el = document.getElementById('countdown-date');
            if (el) { el.textContent = v; el.setAttribute('data-countdown', v); return true; }
            return false;
        }
        if (!place()) {
            document.addEventListener('DOMContentLoaded', place);
        }
    })();
    </script>
    <?php
}
add_action( 'wp_footer', 'pooja_countdown_inject_date', 5 );
