<?php
/* Template Name: Contact Page */
get_header(); ?>
<main class="container section">
  <div class="card">
    <h1>Contact Janani Barath</h1>
    <p>Bangalore-based and supporting clients across India.</p>
    <a class="btn btn-primary" href="<?php echo esc_url(sr_whatsapp_link()); ?>">WhatsApp Me</a>
  </div>
  <?php get_template_part('template-parts/components/contact-form-section'); ?>
</main>
<?php get_footer(); ?>
