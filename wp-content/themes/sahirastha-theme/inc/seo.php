<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', function () {
    $canonical = 'https://sahirastha.in' . wp_parse_url(home_url(add_query_arg([], $GLOBALS['wp']->request ?? '')), PHP_URL_PATH);
    if (is_front_page()) {
        $canonical = 'https://sahirastha.in/';
    }
    echo '<link rel="canonical" href="' . esc_url($canonical) . '" />' . "\n";
    echo '<meta property="og:site_name" content="SahiRastha" />' . "\n";
    echo '<meta property="og:type" content="website" />' . "\n";
    echo '<meta property="og:url" content="' . esc_url($canonical) . '" />' . "\n";
    echo '<meta name="description" content="SahiRastha by Janani Barath: practical insurance guidance and LIC customer support." />' . "\n";

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => 'SahiRastha',
        'url' => 'https://sahirastha.in',
        'email' => get_theme_mod('sr_email', 'janani.barath@gmail.com'),
        'telephone' => get_theme_mod('sr_whatsapp', '+91-6364659339'),
        'areaServed' => 'India',
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>';
}, 5);
