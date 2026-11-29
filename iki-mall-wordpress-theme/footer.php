<?php if (!function_exists("elementor_theme_do_location") || !elementor_theme_do_location("footer")) : ?>
<footer class="site" id="site-footer">
  <div class="wrap iki-footer-inner">
    <div class="iki-footer-brand">
      <a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(get_bloginfo('name') ?: 'IKI MALL'); ?></a>
      <p><?php echo esc_html(get_bloginfo('description')); ?></p>
    </div>
    <nav class="iki-footer-nav" aria-label="<?php esc_attr_e('Footer navigation', 'iki-mall'); ?>">
      <?php wp_nav_menu(array('theme_location'=>'footer','container'=>false,'fallback_cb'=>false,'depth'=>1)); ?>
    </nav>
    <p class="iki-copyright">&copy; <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(get_bloginfo('name') ?: 'IKI Mall'); ?>. <?php esc_html_e('All rights reserved.', 'iki-mall'); ?></p>
  </div>
</footer>
<?php endif; ?>
<script>(function(){var b=document.querySelector(".burger"),m=document.getElementById("iki-mobile-menu");if(!b||!m)return;b.addEventListener("click",function(){var open=b.getAttribute("aria-expanded")==="true";b.setAttribute("aria-expanded",String(!open));m.hidden=open;});})();</script>
<?php wp_footer(); ?>
</body>
</html>
