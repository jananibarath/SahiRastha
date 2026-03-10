<section class="section">
  <div class="container">
    <?php sr_section_heading('Featured Service Support'); ?>
    <div class="grid cards-3">
      <?php
      $items = ['Nominee Updates','Address/Contact Updates','Duplicate Document Guidance','Revival Support','Premium Reminders','Death Claim Guidance','Maturity Claim Guidance','Document Checklist Help'];
      foreach ($items as $item) {
        get_template_part('template-parts/components/service-card', null, ['title' => $item, 'text' => 'Practical support tailored to your specific request.']);
      }
      ?>
    </div>
  </div>
</section>
