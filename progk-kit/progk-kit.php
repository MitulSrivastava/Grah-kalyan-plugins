<?php
/**
 * Plugin Name:  ProgK Kit
 * Description:  Premium Elementor widget kit for Grah Kalyan — Hero Slider, Services, Latest Poojas, How It Works, Testimonials, Articles, and Floating CTA. Mobile-first, app-like UX.
 * Plugin URI:   #
 * Version:      1.0.0
 * Author:       Mitul Srivastava
 * Author URI:   #
 * Text Domain:  progk-kit
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PROGK_KIT_VERSION', '1.0.0' );
define( 'PROGK_KIT_DIR',     plugin_dir_path( __FILE__ ) );
define( 'PROGK_KIT_URL',     plugin_dir_url( __FILE__ ) );

/**
 * Enqueue shared plugin assets (CSS design tokens + shared JS utils).
 */
function progk_kit_enqueue_assets() {
	wp_enqueue_style(
		'progk-kit-fonts',
		'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap',
		[],
		null
	);
	wp_enqueue_style(
		'font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
		[],
		'6.4.0'
	);
	wp_enqueue_style(
		'progk-kit',
		PROGK_KIT_URL . 'assets/css/progk-kit.css',
		[ 'font-awesome' ],
		PROGK_KIT_VERSION
	);
	wp_enqueue_script(
		'progk-kit',
		PROGK_KIT_URL . 'assets/js/progk-kit.js',
		[],
		PROGK_KIT_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'progk_kit_enqueue_assets' );
add_action( 'elementor/preview/enqueue_styles', 'progk_kit_enqueue_assets' );

/**
 * Register all ProgK Kit widgets with Elementor.
 */
function progk_kit_register_widgets( $widgets_manager ) {
	$widget_files = [
		'class-progk-hero.php',
		'class-progk-services.php',
		'class-progk-latest-poojas.php',
		'class-progk-how-it-works.php',
		'class-progk-testimonials.php',
		'class-progk-articles.php',
		'class-progk-floating-cta.php',
	];

	foreach ( $widget_files as $file ) {
		$path = PROGK_KIT_DIR . 'widgets/' . $file;
		if ( file_exists( $path ) ) {
			require_once $path;
		}
	}

	$widgets = [
		'ProgK_Hero_Widget',
		'ProgK_Services_Widget',
		'ProgK_Latest_Poojas_Widget',
		'ProgK_How_It_Works_Widget',
		'ProgK_Testimonials_Widget',
		'ProgK_Articles_Widget',
		'ProgK_Floating_CTA_Widget',
	];

	foreach ( $widgets as $class ) {
		if ( class_exists( $class ) ) {
			$widgets_manager->register( new $class() );
		}
	}
}
add_action( 'elementor/widgets/register', 'progk_kit_register_widgets' );
