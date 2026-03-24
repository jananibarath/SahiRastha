<?php get_header(); ?>
<main class="container section">
  <?php if (have_posts()) : ?>
    <div class="grid cards-2">
      <?php while (have_posts()) : the_post(); ?>
        <?php get_template_part('template-parts/components/blog-card'); ?>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
  <?php else : ?>
    <p>No content found.</p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
