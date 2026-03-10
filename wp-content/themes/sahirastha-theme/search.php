<?php get_header(); ?>
<main class="container section">
  <h1>Search Results for: <?php echo esc_html(get_search_query()); ?></h1>
  <?php get_search_form(); ?>
  <div class="grid cards-2">
    <?php while (have_posts()) : the_post(); ?>
      <?php get_template_part('template-parts/components/blog-card'); ?>
    <?php endwhile; ?>
  </div>
  <?php the_posts_pagination(); ?>
</main>
<?php get_footer(); ?>
