<section class="section">
  <div class="container">
    <?php sr_section_heading('FAQ Preview'); ?>
    <?php
    $items = [
      ['q' => 'How do I know what insurance guidance category I need?', 'a' => 'Janani helps you map your family stage and obligations to a practical category.'],
      ['q' => 'Can you support customers outside Bangalore?', 'a' => 'Yes, Janani supports families and LIC customers across India through remote guidance.'],
      ['q' => 'Can you help with nominee updates and documentation?', 'a' => 'Yes, support includes guidance for nominee, address updates, and service documentation.'],
      ['q' => 'Can I contact you on WhatsApp?', 'a' => 'Yes, WhatsApp is the fastest way to start.'],
    ];
    get_template_part('template-parts/components/faq-accordion', null, ['items' => $items]);
    ?>
  </div>
</section>
