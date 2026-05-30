<?php
/**
 * Plugin Name:  GK Hero Slider
 * Description:  Full-featured hero slider Elementor widget for Grah Kalyan. Pixel-perfect port of the standalone HTML/CSS/JS design.
 * Version:      1.2.1
 * Author:       Grah Kalyan
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GKHS_VERSION', '1.2.1' );
define( 'GKHS_URL',     plugin_dir_url( __FILE__ ) );
define( 'GKHS_PATH',    plugin_dir_path( __FILE__ ) );

/* ── 1. Check Elementor is active ───────────────────────────────────────── */
add_action( 'plugins_loaded', 'gkhs_init' );

function gkhs_init() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', function() {
			echo '<div class="notice notice-warning"><p><strong>GK Hero Slider</strong> requires Elementor to be installed and active.</p></div>';
		} );
		return;
	}

	/* ── 2. Register assets (not enqueue — Elementor does that on demand) ── */
	add_action( 'elementor/frontend/after_register_styles',  'gkhs_register_styles' );
	add_action( 'elementor/frontend/after_register_scripts', 'gkhs_register_scripts' );

	/* ── Editor assets (so the widget preview works inside the editor) ── */
	add_action( 'elementor/editor/after_enqueue_scripts', 'gkhs_editor_scripts' );
	add_action( 'elementor/editor/after_enqueue_styles',  'gkhs_editor_styles' );

	/* ── 3. Register widget ─────────────────────────────────────────────── */
	add_action( 'elementor/widgets/register', 'gkhs_register_widget' );
}

function gkhs_register_styles() {
	wp_register_style(
		'gkhs-google-fonts',
		'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Playfair+Display:wght@500;600;700&display=swap',
		[],
		null
	);
	wp_register_style(
		'gkhs-fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
		[],
		'6.4.0'
	);
	wp_register_style(
		'gkhs-style',
		GKHS_URL . 'assets/gk-hero.css',
		[ 'gkhs-google-fonts', 'gkhs-fontawesome' ],
		GKHS_VERSION
	);
}

function gkhs_register_scripts() {
	wp_register_script(
		'gkhs-script',
		GKHS_URL . 'assets/gk-hero.js',
		[],           // No jQuery dependency — pure vanilla JS
		GKHS_VERSION,
		true          // Load in footer
	);
}

/* Enqueue inside editor so the live preview works */
function gkhs_editor_scripts() {
	gkhs_register_scripts();
	wp_enqueue_script( 'gkhs-script' );
}

function gkhs_editor_styles() {
	gkhs_register_styles();
	wp_enqueue_style( 'gkhs-style' );
}

function gkhs_register_widget( $widgets_manager ) {
	require_once GKHS_PATH . 'widget.php';
	$widgets_manager->register( new GKHS_Widget() );
}
