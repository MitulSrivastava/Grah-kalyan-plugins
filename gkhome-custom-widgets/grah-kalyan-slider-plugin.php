<?php
/**
 * Plugin Name: Grah Kalyan Home Custom Widgets
 * Description: Custom Elementor Widgets for Grah Kalyan Home Sections (Hero, How It Works, Testimonials, Poojas, Articles, Services).
 * Plugin URI:  #
 * Version:     3.1.2
 * Author:      Mitul Srivastav
 * Author URI:  #
 * Text Domain: gk-elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

function gkhome_register_widgets( $widgets_manager ) {
	// Include widget files
	require_once( __DIR__ . '/widgets/gk-hero-widget.php' );
	require_once( __DIR__ . '/widgets/gkhome-testimonials-widget.php' );
	require_once( __DIR__ . '/widgets/gkhome-latest-poojas-widget.php' );
	require_once( __DIR__ . '/widgets/gkhome-articles-widget.php' );
	require_once( __DIR__ . '/widgets/gkhome-services-widget.php' );
	require_once( __DIR__ . '/widgets/gkhome-how-it-works-widget.php' );
	
	// Register widgets
	$widgets_manager->register( new \GKHome_Hero_Widget() );
	$widgets_manager->register( new \GkHome_Testimonials_Widget() );
	$widgets_manager->register( new \GkHome_Latest_Poojas_Widget() );
	$widgets_manager->register( new \GkHome_Articles_Widget() );
	$widgets_manager->register( new \GkHome_Services_Widget() );
	$widgets_manager->register( new \GkHome_How_It_Works_Widget() );
}
add_action( 'elementor/widgets/register', 'gkhome_register_widgets' );
