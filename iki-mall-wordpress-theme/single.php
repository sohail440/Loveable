<?php
/**
 * Single blog post template for IKI Mall.
 *
 * @package IKI_Mall
 */
get_header();
?>
<main id="primary" class="site-main">
<?php while (have_posts()) : the_post(); ?>
  <article <?php post_class("iki-single-post"); ?>>
    <header class="article-hero">
      <?php if (has_post_thumbnail()) { the_post_thumbnail("full", array("loading" => "eager")); } ?>
      <div class="cap">
        <div class="wrap">
          <span class="eyebrow"><?php echo esc_html(get_the_date()); ?></span>
          <h1><?php the_title(); ?></h1>
        </div>
      </div>
    </header>
    <div class="article-body">
      <?php the_content(); ?>
      <?php wp_link_pages(); ?>
    </div>
  </article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
