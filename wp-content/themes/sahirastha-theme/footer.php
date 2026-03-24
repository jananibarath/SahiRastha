<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h3>SahiRastha</h3>
        <p>Janani Barath<br>Insurance Advisor | Registered LIC Agent</p>
      </div>
      <div>
        <h3>Contact</h3>
        <p>Email: <a href="mailto:<?php echo esc_attr(get_theme_mod('sr_email', 'janani.barath@gmail.com')); ?>"><?php echo esc_html(get_theme_mod('sr_email', 'janani.barath@gmail.com')); ?></a></p>
        <p>WhatsApp: <a href="<?php echo esc_url(sr_whatsapp_link()); ?>"><?php echo esc_html(get_theme_mod('sr_whatsapp', '+91-6364659339')); ?></a></p>
      </div>
      <div>
        <h3>Navigate</h3>
        <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'fallback_cb' => false]); ?>
      </div>
    </div>
    <p class="footer-disclaimer"><?php echo esc_html(get_theme_mod('sr_disclaimer')); ?></p>
  </div>
</footer>
<?php get_template_part('template-parts/components/whatsapp-float'); ?>
<?php wp_footer(); ?>
</body>
</html>
