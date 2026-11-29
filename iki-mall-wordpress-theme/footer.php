<?php if (!function_exists("elementor_theme_do_location") || !elementor_theme_do_location("footer")) : ?>
<footer class="site" id="site-footer">
  <div class="wrap iki-footer-inner">
    <div class="wordmark">IKIMALL</div>
    <div class="cols iki-footer-cols">
      <div class="iki-footer-brand">
        <a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(get_bloginfo('name') ?: 'IKI MALL'); ?></a>
        <p><?php echo esc_html(get_bloginfo('description')); ?></p>
      </div>
      <div><h4><?php esc_html_e('Shop', 'iki-mall'); ?></h4><?php wp_nav_menu(array('theme_location'=>'footer_shop','container'=>false,'fallback_cb'=>false,'depth'=>1)); ?></div>
      <div><h4><?php esc_html_e('Help', 'iki-mall'); ?></h4><?php wp_nav_menu(array('theme_location'=>'footer_help','container'=>false,'fallback_cb'=>false,'depth'=>1)); ?></div>
      <div><h4><?php esc_html_e('Get in touch', 'iki-mall'); ?></h4><p><?php echo esc_html(get_option('admin_email')); ?></p><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Contact us', 'iki-mall'); ?></a></div>
    </div>
    <p class="iki-copyright">&copy; <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(get_bloginfo('name') ?: 'IKI Mall'); ?>. <?php esc_html_e('All rights reserved.', 'iki-mall'); ?></p>
  </div>>
</footer>
<?php endif; ?>
<script>(function(){var b=document.querySelector(".burger"),m=document.getElementById("iki-mobile-menu");if(!b||!m)return;b.addEventListener("click",function(){var open=b.getAttribute("aria-expanded")==="true";b.setAttribute("aria-expanded",String(!open));m.hidden=open;});})();</script>
<?php wp_footer(); ?>
</body>
</html>
