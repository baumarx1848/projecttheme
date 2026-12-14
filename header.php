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
<?php
$header_title = 'Welcome to Qikidepia';
$header_tagline = 'The free sister-encyclopedia that anyone can illustrate.';
$header_wikipedia_image = 'assets/images/Wikipedia Hyperlink_Final.svg';
$header_wikipedia_url = 'https://en.wikipedia.org/';

if ( is_page('volunteer-page') ) {
  $header_title = 'Become a part of our canvas!';
  $header_tagline = 'a picture can be worth a thousand words, after all';
  $header_wikipedia_image = 'assets/images/WIKIPEDIA_DONATION_HYPERLINK.svg';
  $header_wikipedia_url = 'https://donate.wikimedia.org';
}

if ( is_page('an-article-about-rubber-ducks') ) {
$header_title = 'Qikidepia- An article about Rubber Ducks!';
$header_tagline = 'The free sister-encyclopedia that anyone can illustrate.';
$header_wikipedia_image = 'assets/images/Wikipedia Hyperlink_Final.svg';
$header_wikipedia_url = 'https://en.wikipedia.org/';
}

if ( is_page('an-article-about-blobjects') ) {
$header_title = 'Qikidepia- An article about Blobjects!';
$header_tagline = 'The free sister-encyclopedia that anyone can illustrate.';
$header_wikipedia_image = 'assets/images/Wikipedia Hyperlink_Final.svg';
$header_wikipedia_url = 'https://en.wikipedia.org/';
}

if ( is_page('an-article-about-the-sweater-curse') ) {
$header_title = 'Qikidepia- An article for The Sweater Curse!';
$header_tagline = 'The free sister-encyclopedia that anyone can illustrate.';
$header_wikipedia_image = 'assets/images/Wikipedia Hyperlink_Final.svg';
$header_wikipedia_url = 'https://en.wikipedia.org/';
}

if ( is_page('imprint') ) {
$header_title = 'Qikidepia- Its Imprint';
$header_tagline = 'The free sister-encyclopedia that anyone can illustrate.';
$header_wikipedia_image = 'assets/images/Wikipedia Hyperlink_Final.svg';
$header_wikipedia_url = 'https://en.wikipedia.org/';
}

if ( is_page('a-missing-article') ) {
$header_title = 'Qikidepia- An empty canvas!';
$header_tagline = 'Would you like to help by painting it in?';
$header_wikipedia_image = 'assets/images/Wikipedia Hyperlink_Final.svg';
$header_wikipedia_url = 'https://en.wikipedia.org/';
}

if ( is_page('our-privacy-policy') ) {
$header_title = 'Qikidepia- Its privacy policy!';
$header_tagline = 'The free sister-encyclopedia that anyone can illustrate.';
$header_wikipedia_image = 'assets/images/Wikipedia Hyperlink_Final.svg';
$header_wikipedia_url = 'https://en.wikipedia.org/';
}

?>

  <header id="masthead" class="site-header">
    <a class="header-wikipedia"
       href="<?php echo esc_url($header_wikipedia_url); ?>"
       aria-label="<?php esc_attr_e('Visit Wikipedia', 'projecttheme'); ?>">
      <img src="<?php echo esc_url(get_theme_file_uri($header_wikipedia_image)); ?>" alt="">
    </a>

    <div class="site-branding">
      <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
        <h1><?php echo esc_html($header_title); ?></h1>
      </a>
      <h2><?php echo esc_html($header_tagline); ?></h2>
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
