<?php
/* Template Name: Downloads Checklists Page */
get_header(); ?>
<main class="container section">
  <?php sr_section_heading('Downloads / Checklists', 'Practical checklist resources for common requests.'); ?>
  <div class="grid cards-3">
    <?php
    $files = [
      ['Documents Needed for Nominee Update','Checklist for nominee updates','/mock-downloads/nominee-update-checklist.txt'],
      ['Documents Needed for Address/Contact Update','Checklist for profile updates','/mock-downloads/address-contact-update-checklist.txt'],
      ['What to Do if an LIC Document Is Lost','Immediate steps checklist','/mock-downloads/lost-document-guidance.txt'],
      ['Revival Checklist for Lapsed Insurance','Practical revival prep list','/mock-downloads/revival-checklist.txt'],
      ['Death Claim Document Checklist','Claim document support checklist','/mock-downloads/death-claim-checklist.txt'],
      ['Maturity Claim Checklist','Maturity readiness checklist','/mock-downloads/maturity-claim-checklist.txt'],
      ['Annual Insurance Review Checklist for Families','Yearly review worksheet','/mock-downloads/annual-insurance-review-checklist.txt'],
    ];
    foreach ($files as $f) {
      get_template_part('template-parts/components/checklist-card', null, ['title'=>$f[0],'description'=>$f[1],'url'=>$f[2]]);
    }
    ?>
  </div>
</main>
<?php get_footer(); ?>
