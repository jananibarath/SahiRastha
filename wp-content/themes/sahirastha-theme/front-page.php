<?php get_header(); ?>
<main>
  <section class="hero">
    <div class="container">
      <h1>Janani Barath<br>Insurance Advisor | Registered LIC Agent</h1>
      <p class="subtitle">Helping families choose insurance with clarity — and supporting LIC customers long after the purchase is complete.</p>
      <p>From choosing the right insurance category to handling nominee updates, address changes, lost documents, revival support, and claim guidance — Janani supports customers through the full journey.</p>
      <div class="cta-row">
        <a class="btn btn-primary" href="<?php echo esc_url(sr_whatsapp_link()); ?>">WhatsApp Me</a>
        <a class="btn btn-secondary" href="<?php echo esc_url(home_url('/contact/')); ?>">Need Help with an Existing LIC Service Request?</a>
      </div>
    </div>
  </section>

  <section class="section"><div class="container"><?php sr_section_heading('Trust & Credibility'); ?>
    <div class="grid cards-2"><?php foreach ([
      'Informed guidance, not pressure selling',
      'Support for families across India',
      'Help with LIC service requests and documentation',
      'Clear explanations in plain English'
    ] as $item) { echo '<div class="card"><p>' . esc_html($item) . '</p></div>'; } ?>
    </div>
  </div></section>

  <?php get_template_part('template-parts/sections/home-services'); ?>
  <?php get_template_part('template-parts/sections/home-featured-support'); ?>
  <?php get_template_part('template-parts/sections/home-featured-posts'); ?>
  <?php get_template_part('template-parts/sections/home-faq-preview'); ?>
  <?php get_template_part('template-parts/sections/home-lead-capture'); ?>
</main>
<?php get_footer(); ?>
