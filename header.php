<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="site-nav">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-brand">
<span class="dot"></span><span>maltehübner<strong>.bike</strong></span>
    </a>
    <?php
    wp_nav_menu([
        'theme_location' => 'primary',
        'container'       => false,
        'menu_class'      => 'nav-links',
        'fallback_cb'     => 'malte_races_fallback_menu',
        'depth'           => 1,
    ]);
    ?>
</nav>
<?php

function malte_races_fallback_menu(): void {
    echo '<ul class="nav-links">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Rennen</a></li>';
    echo '<li><a href="' . esc_url(home_url('/termine/')) . '">Termine</a></li>';
    echo '</ul>';
}
