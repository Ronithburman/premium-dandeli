<?php
/**
 * Premium Dandeli Resort Theme Functions and Definitions
 *
 * @package Premium_Dandeli
 * @version 2.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function premium_dandeli_setup() {
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'primary-menu' => esc_html__('Primary Minimal Navigation', 'premium-dandeli'),
    ]);

    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    add_theme_support('custom-logo', [
        'height'      => 140,
        'width'       => 340,
        'flex-width'  => true,
        'flex-height' => true,
    ]);
}
add_action('after_setup_theme', 'premium_dandeli_setup');

/**
 * Enqueue scripts and styles.
 * High-performance CDN enqueues for Tailwind CSS, Lenis Smooth Scroll, and GSAP + ScrollTrigger.
 */
function premium_dandeli_enqueue_scripts() {
    // Google Fonts: Playfair Display (Luxury High-Contrast Serif) & Montserrat / Inter (Geometric Sans)
    wp_enqueue_style(
        'premium-dandeli-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,900;1,400;1,600&display=swap',
        [],
        null
    );

    // Phosphor Icons Light Weight Stylesheet (Architectural / Print Editorial Icons)
    wp_enqueue_style(
        'phosphor-icons-light',
        'https://unpkg.com/@phosphor-icons/web@2.1.1/src/light/style.css',
        [],
        '2.1.1'
    );

    // Compiled & Minified Production Tailwind CSS Bundle
    $tailwind_css_path = get_theme_file_path('assets/css/tailwind.min.css');
    $tailwind_css_ver  = file_exists($tailwind_css_path) ? filemtime($tailwind_css_path) : wp_get_theme()->get('Version');
    wp_enqueue_style(
        'premium-dandeli-tailwind',
        get_theme_file_uri('assets/css/tailwind.min.css'),
        ['premium-dandeli-fonts', 'phosphor-icons-light'],
        $tailwind_css_ver
    );

    // Theme Main Stylesheet (Loaded after Tailwind so custom architectural overrides keep priority)
    $style_css_path = get_stylesheet_directory() . '/style.css';
    $style_css_ver  = file_exists($style_css_path) ? filemtime($style_css_path) : wp_get_theme()->get('Version');
    wp_enqueue_style(
        'premium-dandeli-style',
        get_stylesheet_uri(),
        ['premium-dandeli-fonts', 'phosphor-icons-light', 'premium-dandeli-tailwind'],
        $style_css_ver
    );

    // Lenis Smooth Scroll via CDN
    wp_enqueue_script(
        'lenis',
        'https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js',
        [],
        '1.1.20',
        true
    );

    // GSAP Core via CDN
    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        [],
        '3.12.5',
        true
    );

    // GSAP ScrollTrigger Plugin via CDN
    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
        ['gsap'],
        '3.12.5',
        true
    );
}
add_action('wp_enqueue_scripts', 'premium_dandeli_enqueue_scripts');

/**
 * Add preconnect resource hints for Google Fonts and CDNs.
 */
function premium_dandeli_resource_hints($urls, $relation_type) {
    if ('preconnect' === $relation_type) {
        $urls[] = ['href' => 'https://fonts.googleapis.com', 'crossorigin' => false];
        $urls[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin' => true];
        $urls[] = ['href' => 'https://cdnjs.cloudflare.com', 'crossorigin' => true];
        $urls[] = ['href' => 'https://cdn.jsdelivr.net', 'crossorigin' => true];
        $urls[] = ['href' => 'https://unpkg.com', 'crossorigin' => true];
    }
    return $urls;
}
add_filter('wp_resource_hints', 'premium_dandeli_resource_hints', 10, 2);

/**
 * Helper function to safely retrieve theme image URLs.
 */
function premium_dandeli_asset($relative_path, $fallbacks = []) {
    $primary_file = get_theme_file_path($relative_path);
    if (file_exists($primary_file)) {
        return get_theme_file_uri($relative_path);
    }

    foreach ($fallbacks as $fallback) {
        $fallback_file = get_theme_file_path($fallback);
        if (file_exists($fallback_file)) {
            return get_theme_file_uri($fallback);
        }
    }

    return get_theme_file_uri($relative_path);
}
