<article class="card">
  <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
  <p class="post-meta"><?php echo esc_html(get_the_date()); ?></p>
  <p><?php echo esc_html(get_the_excerpt()); ?></p>
</article>
