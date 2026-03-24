<?php
/* Template Name: FAQ Page */
get_header(); ?>
<main class="container section">
<?php sr_section_heading('Frequently Asked Questions');
$items = [
['q'=>'How do I know what category of insurance guidance I need?','a'=>'Start with your family goals and obligations; Janani helps map them to the right broad category.'],
['q'=>'Do you help only in Bangalore?','a'=>'No, support is available for clients across India.'],
['q'=>'Can you help with existing LIC service requests?','a'=>'Yes, this is a major support area including documentation and service guidance.'],
['q'=>'Can you help with nominee updates?','a'=>'Yes, including checklist and process guidance.'],
['q'=>'Can you help if an LIC document is lost?','a'=>'Yes, Janani guides you through duplicate-document process steps.'],
['q'=>'Can you guide families through claim documentation?','a'=>'Yes, including maturity and death claim documentation support.'],
['q'=>'Do you only help with buying insurance or also after purchase?','a'=>'Both, with strong focus on after-sales service support.'],
['q'=>'Can I contact you on WhatsApp?','a'=>'Yes, WhatsApp is the fastest contact path.'],
['q'=>'Do I need to visit an office?','a'=>'Many requests can be guided remotely depending on requirements.'],
['q'=>'What kind of documents may be needed for common LIC service requests?','a'=>'Identity, address proof, policy details, request forms, and supporting declarations as applicable.'],
];
get_template_part('template-parts/components/faq-accordion', null, ['items'=>$items]);
?>
</main>
<?php get_footer(); ?>
