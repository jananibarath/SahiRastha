<article class="card">
  <h3><?php echo esc_html($args['title'] ?? 'Checklist'); ?></h3>
  <p><?php echo esc_html($args['description'] ?? ''); ?></p>
  <a class="btn btn-secondary" href="<?php echo esc_url($args['url'] ?? '#'); ?>" download>Download</a>
</article>
