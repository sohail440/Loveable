<?php
/**
 * Elementor rendering template for IKI Mall.
 * Elementor-built pages use native Elementor content here; legacy IKI
 * templates remain the fallback until each page is rebuilt in Elementor.
 */
if (!defined("ABSPATH")) {
    exit;
}

get_header();
?>
<main id="primary" class="site-main iki-elementor-content">
    <?php
    while (have_posts()) :
        the_post();
        the_content();
    endwhile;
    ?>
</main>
<?php
get_footer();
