<?php
/**
 * Template Name: Checkout Page
 * Description: Native WooCommerce checkout page for IKI Mall.
 */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="primary" class="site-main">
  <div class="page-hero"><div class="wrap">
    <span class="eyebrow"><?php esc_html_e('Secure checkout', 'iki-mall'); ?></span>
    <h1><?php esc_html_e('Complete your order', 'iki-mall'); ?></h1>
    <p><?php esc_html_e('Enter your delivery details. Cash on delivery is available when enabled in WooCommerce payments.', 'iki-mall'); ?></p>
  </div></div>
  <section style="padding-top:0"><div class="wrap">
    <?php
    if (class_exists('WooCommerce')) {
        echo do_shortcode('[woocommerce_checkout]');
    } else {
        echo '<p>' . esc_html__('Please activate WooCommerce to use checkout.', 'iki-mall') . '</p>';
    }
    ?>
  </div></section>
</main>
<?php get_footer(); ?>
