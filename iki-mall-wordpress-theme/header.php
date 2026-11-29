<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if (!function_exists("elementor_theme_do_location") || !elementor_theme_do_location("header")) : ?>
<header class="site always-solid" id="site-header">
  <div class="bar">
    <div class="logo">
      <?php if (has_custom_logo()) { the_custom_logo(); } else { echo '<a href="' . esc_url(home_url('/')) . '" rel="home">' . esc_html(get_bloginfo('name') ?: 'IKI MALL') . '</a>'; } ?>
    </div>
    <nav class="main" aria-label="<?php esc_attr_e('Primary navigation', 'iki-mall'); ?>">
      <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'items_wrap'=>'%3$s','fallback_cb'=>'iki_mall_primary_menu_fallback','depth'=>1)); ?>
    </nav>
    <div class="head-icons">
      <a class="icon-btn" href="<?php echo esc_url(home_url('/?s=')); ?>" aria-label="<?php esc_attr_e('Search', 'iki-mall'); ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
      </a>
      <?php if (class_exists('WooCommerce')) : ?>
      <a class="icon-btn" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="<?php esc_attr_e('Shopping cart', 'iki-mall'); ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.4L22 9H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
        <span class="cart-badge"><?php echo function_exists('WC') && WC()->cart ? absint(WC()->cart->get_cart_contents_count()) : 0; ?></span>
      </a>
      <?php endif; ?>
    </div>
  <button class="icon-btn burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="iki-mobile-menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
  </div>
  <div class="iki-mobile-menu" id="iki-mobile-menu" hidden><?php wp_nav_menu(array("theme_location"=>"primary","container"=>false,"fallback_cb"=>"iki_mall_primary_menu_fallback","depth"=>1)); ?></div>
</header>
<?php endif; ?>
