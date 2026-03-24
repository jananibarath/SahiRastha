<div class="grid cards-3">
  <?php
  $featured_posts = get_posts(['numberposts' => 6]);
  foreach ($featured_posts as $post) : setup_postdata($post);
    get_template_part('template-parts/components/blog-card');
  endforeach;
  wp_reset_postdata();
  ?>
</div>
