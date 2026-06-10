<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- CSS Animated Starfield Background -->
<div class="starfield-wrapper">
    <div class="stars"></div>
    <div class="stars2"></div>
</div>

<div class="site-wrapper">
    <header class="site-header">
        <div class="container header-inner">
            <div class="site-branding">
                <h1 class="site-title">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                        <?php bloginfo( 'name' ); ?>
                    </a>
                </h1>
                <?php
                $elite_description = get_bloginfo( 'description', 'display' );
                if ( $elite_description || is_customize_preview() ) :
                    ?>
                    <p class="site-description" style="color: var(--space-text-muted); font-size: 0.8rem; margin: 0; text-transform: uppercase; letter-spacing: 2px;">
                        <?php echo $elite_description; ?>
                    </p>
                <?php endif; ?>
            </div><!-- .site-branding -->

            <nav class="main-navigation">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'fallback_cb'    => false, // Do not show fallback page menu
                ) );
                ?>
            </nav><!-- .main-navigation -->
        </div><!-- .container -->
    </header><!-- .site-header -->

    <div class="site-content">
        <div class="container">
