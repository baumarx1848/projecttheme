<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">

  <header id="masthead" class="site-header">
    <a class="header-wikipedia"
       href="https://en.wikipedia.org/"
       aria-label="<?php esc_attr_e('Visit Wikipedia', 'projecttheme'); ?>">
      <img src="<?php echo esc_url(get_theme_file_uri('assets/images/Wikipedia Hyperlink_Final.svg')); ?>" alt="">
    </a>

    <div class="site-branding">
      <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
        <h1>Welcome to Qikidepia</h1>
      </a>
      <h2>The free sister-encyclopedia that anyone can illustrate.</h2>
    </div><!-- .site-branding -->

    <nav id="site-navigation" class="main-navigation">
        <span class="header-hamburger" aria-hidden="true">
          <img src="<?php echo esc_url(get_theme_file_uri('assets/images/Hamburger_Menu.svg')); ?>" alt="">
        </span>
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'menu-main',
            'menu_id'        => 'menu-main',
            'menu_class'     => 'main-menu',
            'container_class' => 'main-menu-container',
          )
        );
        ?>

    </nav><!-- #site-navigation -->
  </header><!-- #masthead -->

  <div id="content" class="site-content">
