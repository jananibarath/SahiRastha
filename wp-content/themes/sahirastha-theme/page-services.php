<?php
/* Template Name: Services Page */
get_header(); ?>
<main class="container section">
  <?php sr_section_heading('New Insurance Guidance'); ?>
  <div class="grid cards-2">
    <?php
    $guidance = ['Family Protection', 'Child Future Planning', 'Savings-Oriented Insurance Guidance', 'Retirement-Oriented Insurance Guidance', 'Insurance Review for Families'];
    foreach ($guidance as $g) {
      get_template_part('template-parts/components/service-card', null, ['title'=>$g,'text'=>'Who it is for, what need it addresses, and how Janani helps you evaluate options in plain English.']);
    }
    ?>
  </div>
  <?php sr_section_heading('Existing LIC Customer Support'); ?>
  <div class="grid cards-2">
    <?php
    $support = ['Nominee update guidance','Address/contact update guidance','Duplicate document guidance','Revival guidance for lapsed cover','Premium reminder support','LIC service request guidance','Maturity claim guidance','Death claim guidance','Document checklist support','Branch/service navigation support'];
    foreach ($support as $s) {
      get_template_part('template-parts/components/service-card', null, ['title'=>$s,'text'=>'Simple explanation, who may need it, and how Janani supports the process.']);
    }
    ?>
  </div>
  <?php get_template_part('template-parts/components/cta-section'); ?>
</main>
<?php get_footer(); ?>
