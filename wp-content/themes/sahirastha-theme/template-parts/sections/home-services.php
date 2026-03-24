<section class="section">
  <div class="container">
    <?php sr_section_heading('Why Choose Me', 'Need-based support, clear explanations, and long-term service commitment.'); ?>
    <div class="grid cards-3">
      <?php
      $cards = [
        ['title' => 'No Mis-Selling', 'text' => 'Every recommendation starts with your family needs, not pressure tactics.'],
        ['title' => 'Need-Based Guidance', 'text' => 'Structured support to compare broad categories with practical clarity.'],
        ['title' => 'After-Purchase Support', 'text' => 'Janani stays available for service requests and documentation support.'],
        ['title' => 'Real-Life Service Help', 'text' => 'Support for nominee, address, and documentation changes.'],
        ['title' => 'Simple Explanations', 'text' => 'Plain-English guidance for confident decisions.'],
      ];
      foreach ($cards as $card) {
        get_template_part('template-parts/components/service-card', null, $card);
      }
      ?>
    </div>

    <?php sr_section_heading('Two Clear Pathways', 'Choose support based on where you are in your insurance journey.'); ?>
    <div class="grid cards-2">
      <?php get_template_part('template-parts/components/service-card', null, ['title' => 'New Insurance Guidance', 'text' => 'Guidance for families who want help understanding insurance categories and making informed decisions.']); ?>
      <?php get_template_part('template-parts/components/service-card', null, ['title' => 'LIC Customer Support', 'text' => 'Support for existing LIC customers who need help with updates, documentation, claims, reminders, and related service requests.']); ?>
    </div>
  </div>
</section>
