<?php
/**
 * Template Name: Cart Page
 * Description: Native WooCommerce cart page for IKI Mall.
 */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="primary" class="site-main">
  <div class="page-hero"><div class="wrap">
    <span class="eyebrow"><?php esc_html_e('Checkout', 'iki-mall'); ?></span>
    <h1><?php esc_html_e('Your cart', 'iki-mall'); ?></h1>
    <p><?php esc_html_e('Cash on delivery across Pakistan. Free shipping on orders over Rs 5,000.', 'iki-mall'); ?></p>
  </div></div>
  <section style="padding-top:0"><div class="wrap">
    <?php
    if (class_exists('WooCommerce')) {
        echo do_shortcode('[woocommerce_cart]');
    } else {
        echo '<p>' . esc_html__('Please activate WooCommerce to use the cart.', 'iki-mall') . '</p>';
    }
    ?>
  </div></section>
</main>
<?php get_footer(); ?>
