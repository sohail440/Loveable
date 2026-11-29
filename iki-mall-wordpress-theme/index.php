<?php
/**
 * Main Template File
 *
 * @package IKI_Mall
 */

get_header();
?>
<main class="wrap" style="padding: 120px 24px 60px;">
<?php
if (have_posts()) :
    while (have_posts()) : the_post();
        the_content();
    endwhile;
else :
    echo "<p>No content found</p>";
endif;
?>
</main>
<?php
get_footer();
