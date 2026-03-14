<?php
/**
 * Header template.
 *
 * @package jaymie-clone
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="container header-inner">
    <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Home">
      <span class="logo-mark">J</span>
    </a>

    <nav class="nav" aria-label="Main Navigation">
      <a href="#top">Home</a>
      <a href="#about">About Us</a>
      <a href="#service">Service</a>
      <a href="#news">News</a>
    </nav>

    <a class="btn contact-btn" href="#contact">Contact Us</a>
  </div>
</header>
