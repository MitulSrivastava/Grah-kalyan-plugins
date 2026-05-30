<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <nav class="navbar">
        <div class="logo">
            <?php bloginfo('name'); ?>.
        </div>
        <div class="nav-links">
            <a href="<?php echo esc_url(home_url('/')); ?>">HOME</a>
            <?php
            wp_nav_menu(array(
                'theme_location' => 'menu-1',
                'menu_id' => 'primary-menu',
                'container' => false,
                'items_wrap' => '%3$s',
                'fallback_cb' => false,
            ));
            ?>
            <a href="#">ABOUT</a>
            <a href="#">CONTACT</a>
        </div>
    </nav>