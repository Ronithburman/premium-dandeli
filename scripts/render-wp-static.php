<?php
/**
 * Standalone Static Site Renderer for Premium Dandeli Resort Theme.
 * Executes header.php, front-page.php, and footer.php using lightweight WordPress shims
 * so the exact theme output can be exported to dist/index.html for static hosting (Cloudflare Pages).
 */

define('ABSPATH', __DIR__ . '/../');
define('PREMIUM_DANDELI_THEME_ROOT', realpath(__DIR__ . '/..'));

$GLOBALS['__pd_styles'] = [];
$GLOBALS['__pd_scripts'] = [];
$GLOBALS['__pd_hints'] = [];

function add_action($hook, $callback, $priority = 10, $accepted_args = 1) {}
function add_filter($hook, $callback, $priority = 10, $accepted_args = 1) {}
function add_theme_support($feature, $args = []) {}
function register_nav_menus($locations = []) {}
function wp_body_open() {}
function has_custom_logo() { return false; }
function the_custom_logo() {}

function language_attributes($doctype = 'html') {
    echo 'lang="en-US"';
}

function bloginfo($show = '') {
    echo htmlspecialchars(get_bloginfo($show), ENT_QUOTES, 'UTF-8');
}

function get_bloginfo($show = '', $filter = 'raw') {
    switch ($show) {
        case 'charset':
            return 'UTF-8';
        case 'name':
            return 'Premium Dandeli Resort';
        case 'description':
            return 'All-Inclusive Western Ghats Eco Retreat';
        default:
            return '';
    }
}

function __($text, $domain = 'default') {
    return (string) $text;
}

function esc_html($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function esc_attr($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function esc_url($url) {
    return htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8');
}

function esc_html_e($text, $domain = 'default') {
    echo esc_html($text);
}

function esc_attr_e($text, $domain = 'default') {
    echo esc_attr($text);
}

function home_url($path = '') {
    if ($path === '/' || $path === '') {
        return './';
    }
    return './' . ltrim($path, '/');
}

function get_template_directory_uri() {
    return '.';
}

function get_stylesheet_directory() {
    return PREMIUM_DANDELI_THEME_ROOT;
}

function get_stylesheet_uri() {
    return './style.css';
}

function get_theme_file_path($file = '') {
    return PREMIUM_DANDELI_THEME_ROOT . '/' . ltrim($file, '/');
}

function get_theme_file_uri($file = '') {
    return './' . ltrim($file, '/');
}

function add_query_arg($key, $value, $url) {
    $sep = (strpos($url, '?') === false) ? '?' : '&';
    return $url . $sep . rawurlencode((string) $key) . '=' . rawurlencode((string) $value);
}

function date_i18n($format, $timestamp = false) {
    return $timestamp ? date($format, $timestamp) : date($format);
}

function wp_get_theme() {
    return new class {
        public function get($header) {
            if ($header === 'Version') return '2.0.0';
            if ($header === 'Name') return 'Premium Dandeli Resort';
            return '';
        }
    };
}

function body_class($class = '') {
    $classes = trim('home page-template-default page wp-theme-premium-dandeli ' . $class);
    echo 'class="' . esc_attr($classes) . '"';
}

function wp_enqueue_style($handle, $src = '', $deps = [], $ver = false, $media = 'all') {
    $GLOBALS['__pd_styles'][$handle] = [
        'src'   => $src,
        'ver'   => $ver,
        'media' => $media,
    ];
}

function wp_enqueue_script($handle, $src = '', $deps = [], $ver = false, $in_footer = false) {
    $GLOBALS['__pd_scripts'][$handle] = [
        'src'       => $src,
        'ver'       => $ver,
        'in_footer' => $in_footer,
    ];
}

require_once PREMIUM_DANDELI_THEME_ROOT . '/functions.php';
premium_dandeli_enqueue_scripts();

function wp_head() {
    echo "<title>Premium Dandeli Resort | All-Inclusive Western Ghats Eco Retreat</title>\n";
    echo "    <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">\n";
    echo "    <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>\n";
    echo "    <link rel=\"preconnect\" href=\"https://cdnjs.cloudflare.com\" crossorigin>\n";
    echo "    <link rel=\"preconnect\" href=\"https://cdn.jsdelivr.net\" crossorigin>\n";
    echo "    <link rel=\"preconnect\" href=\"https://unpkg.com\" crossorigin>\n";

    foreach ($GLOBALS['__pd_styles'] as $handle => $style) {
        $href = $style['src'];
        if ($style['ver'] !== null && $style['ver'] !== false && $style['ver'] !== '') {
            $href = add_query_arg('ver', $style['ver'], $href);
        }
        echo "    <link rel=\"stylesheet\" id=\"" . esc_attr($handle . '-css') . "\" href=\"" . esc_url($href) . "\" media=\"" . esc_attr($style['media']) . "\">\n";
    }
}

function wp_footer() {
    foreach ($GLOBALS['__pd_scripts'] as $handle => $script) {
        $src = $script['src'];
        if ($script['ver'] !== null && $script['ver'] !== false && $script['ver'] !== '') {
            $src = add_query_arg('ver', $script['ver'], $src);
        }
        echo "<script src=\"" . esc_url($src) . "\" id=\"" . esc_attr($handle . '-js') . "\"></script>\n";
    }
}

function get_header() {
    require PREMIUM_DANDELI_THEME_ROOT . '/header.php';
}

function get_footer() {
    require PREMIUM_DANDELI_THEME_ROOT . '/footer.php';
}

ob_start();
require PREMIUM_DANDELI_THEME_ROOT . '/front-page.php';
$html = ob_get_clean();

echo $html;
