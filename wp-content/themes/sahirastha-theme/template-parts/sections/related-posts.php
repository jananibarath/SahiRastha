<?php
$related = get_posts(['numberposts' => 3, 'post__not_in' => [get_the_ID()], 'category__in' => wp_get_post_categories(get_the_ID())]);
if ($related) : ?>
<section class="section">
  <h2>Related Articles</h2>
  <div class="grid cards-3">
  <?php foreach ($related as $post) : setup_postdata($post); get_template_part('template-parts/components/blog-card'); endforeach; wp_reset_postdata(); ?>
  </div>
</section>
<?php endif; ?>
