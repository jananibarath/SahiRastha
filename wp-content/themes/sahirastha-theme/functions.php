<?php
/**
 * Theme functions for SahiRastha Theme.
 */

if (!defined('ABSPATH')) {
    exit;
}

require get_template_directory() . '/inc/theme-setup.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/helpers.php';

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('sahirastha-theme-style', get_stylesheet_uri(), [], '1.0.0');
    wp_enqueue_script('sahirastha-theme-main', get_template_directory_uri() . '/assets/js/main.js', [], '1.0.0', true);
});
