<?php
/**
 * WooCommerce wrapper template.
 * WooCommerce continues to render its native product, archive, cart and checkout content.
 */
if (!defined("ABSPATH")) { exit; }
get_header();
?>
<main id="primary" class="site-main iki-woocommerce-content">
    <div class="wrap" style="padding-top:120px;padding-bottom:80px">
        <?php woocommerce_content(); ?>
    </div>
</main>
<?php get_footer(); ?>
