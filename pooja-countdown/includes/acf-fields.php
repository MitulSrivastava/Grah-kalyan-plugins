<?php
/**
 * Register the "Puja Content" ACF field group programmatically.
 * Requires ACF Free or ACF Pro.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'acf/init', 'pooja_countdown_register_field_group' );

function pooja_countdown_register_field_group() {
    // Build location rules — one OR-group per post type.
    // The field appears on: product (WooCommerce), pooja (custom CPT), post (fallback).
    $post_types = array( 'product', 'pooja', 'post' );
    $location   = array();
    foreach ( $post_types as $pt ) {
        $location[] = array(
            array(
                'param'    => 'post_type',
                'operator' => '==',
                'value'    => $pt,
            ),
        );
    }

    acf_add_local_field_group( array(
        'key'                   => 'group_pooja_countdown',
        'title'                 => 'Puja Content',
        'fields'                => array(
            array(
                'key'               => 'field_countdown_datetime',
                'label'             => 'Countdown Date & Time',
                'name'              => 'countdown_datetime',
                'type'              => 'date_time_picker',
                'instructions'      => 'Set the date and time when this Pooja starts.',
                'required'          => 0,
                'display_format'    => 'd/m/Y g:i a',
                'return_format'     => 'Y-m-d H:i:s',
                'first_day'         => 1,
            ),
        ),
        'location'              => $location,
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
    ) );
}
