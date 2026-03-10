<?php get_header(); ?>
<main class="container section">
  <h1><?php the_archive_title(); ?></h1>
  <?php the_archive_description('<div class="section-intro">', '</div>'); ?>
  <div class="grid cards-3">
    <?php while (have_posts()) : the_post(); ?>
      <?php get_template_part('template-parts/components/blog-card'); ?>
    <?php endwhile; ?>
  </div>
  <?php the_posts_pagination(); ?>
</main>
<?php get_footer(); ?>
