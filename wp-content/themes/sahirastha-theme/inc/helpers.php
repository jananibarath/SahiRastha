<?php
if (!defined('ABSPATH')) {
    exit;
}

function sr_whatsapp_link(): string
{
    $raw = get_theme_mod('sr_whatsapp', '+91-6364659339');
    $clean = preg_replace('/[^0-9]/', '', $raw);
    return 'https://wa.me/' . $clean;
}

function sr_section_heading(string $title, string $intro = ''): void
{
    get_template_part('template-parts/components/section-heading', null, ['title' => $title, 'intro' => $intro]);
}
