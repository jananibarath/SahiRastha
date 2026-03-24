<div class="faq-list">
  <?php foreach (($args['items'] ?? []) as $item) : ?>
    <div class="faq-item">
      <button class="faq-question"><?php echo esc_html($item['q']); ?></button>
      <div class="faq-answer"><p><?php echo esc_html($item['a']); ?></p></div>
    </div>
  <?php endforeach; ?>
</div>
