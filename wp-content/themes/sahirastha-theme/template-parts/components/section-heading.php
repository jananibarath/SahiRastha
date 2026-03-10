<?php
$title = $args['title'] ?? '';
$intro = $args['intro'] ?? '';
?>
<h2 class="section-title"><?php echo esc_html($title); ?></h2>
<?php if ($intro) : ?><p class="section-intro"><?php echo esc_html($intro); ?></p><?php endif; ?>
