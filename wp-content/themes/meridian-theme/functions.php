<?php

define('MERIDIAN_THEME_VERSION', '1.0');

function meridian_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('responsive-embeds');
    add_theme_support('automatic-feed-links');

    register_nav_menus(array(
        'primary' => __('Primary menu', 'meridian'),
        'footer'  => __('Footer menu', 'meridian'),
    ));
}
add_action('after_setup_theme', 'meridian_theme_setup');

function meridian_enqueue_assets() {
    wp_enqueue_style(
        'meridian-style',
        get_stylesheet_uri(),
        array(),
        MERIDIAN_THEME_VERSION
    );

    wp_enqueue_script(
        'meridian-script',
        get_template_directory_uri() . '/theme.js',
        array(),
        MERIDIAN_THEME_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'meridian_enqueue_assets');

// Calculate read time for Meridian articles
function meridian_read_time($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags($content));
    $minutes = max(1, round($word_count / 200)); // 200 words per minute
    return $minutes;
}
// Load Meridian fonts
function meridian_fonts() {
    wp_enqueue_style('meridian-fonts', 'https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500&family=IBM+Plex+Mono&family=Newsreader:opsz@6..72&display=swap', array(), null);
}
add_action('wp_enqueue_scripts', 'meridian_fonts');