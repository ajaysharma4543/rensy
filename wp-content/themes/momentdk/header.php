<?php
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('header')): ?>
  <?php // Elementor Header template rendered ?>
<?php else: ?>
  <header class="site-header">
    <div class="container site-branding">
      <div class="site-title">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
      </div>
      <nav class="nav-primary" aria-label="<?php esc_attr_e('Primary menu','momentdk'); ?>">
        <?php
          wp_nav_menu([
            'theme_location' => 'primary',
            'container' => false,
            'items_wrap' => '%3$s',
            'fallback_cb' => false,
          ]);
        ?>
      </nav>
    </div>
  </header>
<?php endif; ?>
<main>
