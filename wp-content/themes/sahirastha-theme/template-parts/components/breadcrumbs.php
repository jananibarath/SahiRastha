<nav class="breadcrumbs" aria-label="Breadcrumb">
  <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
  <?php if (!is_front_page()) : ?> / <span><?php echo esc_html(wp_get_document_title()); ?></span><?php endif; ?>
</nav>
