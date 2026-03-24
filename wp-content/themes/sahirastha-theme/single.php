<?php get_header(); ?>
<main class="container section">
  <?php get_template_part('template-parts/components/breadcrumbs'); ?>
  <?php while (have_posts()) : the_post(); ?>
    <article <?php post_class(); ?>>
      <h1><?php the_title(); ?></h1>
      <p class="post-meta"><?php echo esc_html(get_the_date()); ?> · <?php the_category(', '); ?></p>
      <?php the_content(); ?>
    </article>
  <?php endwhile; ?>
  <?php get_template_part('template-parts/sections/related-posts'); ?>
</main>
<?php get_footer(); ?>
