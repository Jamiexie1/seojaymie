<?php
/**
 * Theme setup.
 *
 * @package jaymie-clone
 */

if (! defined('ABSPATH')) {
    exit;
}

function jaymie_clone_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
}
add_action('after_setup_theme', 'jaymie_clone_setup');

function jaymie_clone_assets(): void
{
    wp_enqueue_style('jaymie-clone-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', [], null);
    wp_enqueue_style('jaymie-clone-style', get_stylesheet_uri(), ['jaymie-clone-fonts'], wp_get_theme()->get('Version'));
    wp_enqueue_script('jaymie-clone-script', get_template_directory_uri() . '/assets/js/theme.js', [], wp_get_theme()->get('Version'), true);
}
add_action('wp_enqueue_scripts', 'jaymie_clone_assets');
