<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class GK_FAQ_Elementor_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'gk_premium_faq';
    }

    public function get_title() {
        return esc_html__( 'GK Premium FAQ', 'gk-premium-faq' );
    }

    public function get_icon() {
        return 'eicon-accordion';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    public function get_keywords() {
        return [ 'faq', 'accordion', 'gk', 'pooja' ];
    }

    protected function render() {
        $frontend = new GK_FAQ_Frontend();
        $frontend->render_faq_section();
    }
}
