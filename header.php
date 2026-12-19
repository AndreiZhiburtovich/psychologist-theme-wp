<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="container">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo"><?php bloginfo('name'); ?></a>
        <div class="header-actions">
            <nav><?php wp_nav_menu(['theme_location' => 'main_menu', 'container' => false]); ?></nav>
            <a href="<?php echo esc_url(home_url('/#contacts')); ?>" class="btn-header">Записаться</a>
        </div>
    </div>
</header>
