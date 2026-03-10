<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('sr_contact', [
        'title' => __('SahiRastha Contact Settings', 'sahirastha-theme'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('sr_whatsapp', ['default' => '+91-6364659339', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('sr_whatsapp', ['label' => __('WhatsApp Number', 'sahirastha-theme'), 'section' => 'sr_contact', 'type' => 'text']);

    $wp_customize->add_setting('sr_email', ['default' => 'janani.barath@gmail.com', 'sanitize_callback' => 'sanitize_email']);
    $wp_customize->add_control('sr_email', ['label' => __('Contact Email', 'sahirastha-theme'), 'section' => 'sr_contact', 'type' => 'email']);

    $wp_customize->add_setting('sr_disclaimer', [
        'default' => 'Disclaimer: Insurance issuance, terms, benefits, service outcomes, and claim processes are subject to insurer rules, documentation requirements, underwriting, and applicable conditions.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('sr_disclaimer', ['label' => __('Footer Disclaimer', 'sahirastha-theme'), 'section' => 'sr_contact', 'type' => 'textarea']);
});
