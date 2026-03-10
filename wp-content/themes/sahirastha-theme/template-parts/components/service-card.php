<article class="card">
  <h3><?php echo esc_html($args['title'] ?? 'Service'); ?></h3>
  <p><?php echo esc_html($args['text'] ?? ''); ?></p>
  <a href="<?php echo esc_url(home_url('/contact/')); ?>">Get Support</a>
</article>
