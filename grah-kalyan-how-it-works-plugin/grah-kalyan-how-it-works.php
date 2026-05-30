<?php
/**
 * Plugin Name: Grah Kalyan - How It Works Widget
 * Description: Premium "How It Works" Elementor Widget with Divine Editorial styling and scroll animations.
 * Version:     1.1.0
 * Author:      Grah Kalyan
 * Text Domain: gk-how-it-works
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

function gk_register_how_it_works_widget( $widgets_manager ) {
	require_once( __DIR__ . '/widgets/gk-how-it-works-widget.php' );
	$widgets_manager->register( new \GK_How_It_Works_Widget() );
}
add_action( 'elementor/widgets/register', 'gk_register_how_it_works_widget' );
