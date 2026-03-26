<?php
/**
 * Performance Pro Theme
 * 
 * @package PerformancePro
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('THEME_VERSION', '1.0.0');
define('THEME_DIR', get_template_directory());
define('THEME_URI', get_template_directory_uri());
define('THEME_PATH', trailingslashit(THEME_DIR));
define('THEME_URL', trailingslashit(THEME_URI));

// Composer autoload (if using composer, otherwise use manual requires)
// require_once THEME_PATH . 'vendor/autoload.php';

// Manual autoload for our classes
spl_autoload_register(function ($class) {
    // Project-specific namespace prefix
    $prefix = 'PerformancePro\\';
    
    // Base directory for the namespace prefix
    $base_dir = THEME_PATH . 'app/';
    
    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    // Get the relative class name
    $relative_class = substr($class, $len);
    
    // Replace namespace separators with directory separators
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

// Initialize theme
use PerformancePro\Core\Setup;
use PerformancePro\Core\Enqueue;
use PerformancePro\Blocks\RegisterBlocks;

// Setup theme features
add_action('after_setup_theme', [Setup::class, 'init']);

// Enqueue assets
add_action('wp_enqueue_scripts', [Enqueue::class, 'frontend_assets']);
add_action('admin_enqueue_scripts', [Enqueue::class, 'admin_assets']);

// Register ACF blocks
add_action('acf/init', [RegisterBlocks::class, 'init']);

// Remove WordPress default CSS/JS bloat for performance
add_action('init', function() {
    // Remove emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    
    // Remove block library CSS if not using default blocks
    // wp_dequeue_style('wp-block-library');
    // wp_dequeue_style('wp-block-library-theme');
    // wp_dequeue_style('wc-blocks-style'); // WooCommerce
});

// Disable jQuery migrate
add_action('wp_default_scripts', function($scripts) {
    if (!is_admin() && isset($scripts->registered['jquery'])) {
        $script = $scripts->registered['jquery'];
        if ($script->deps) {
            $script->deps = array_diff($script->deps, ['jquery-migrate']);
        }
    }
});

// Performance: Defer JavaScript loading
add_filter('script_loader_tag', function($tag, $handle) {
    // Skip admin and specific handles that shouldn't be deferred
    if (is_admin() || in_array($handle, ['jquery', 'jquery-core'])) {
        return $tag;
    }
    
    // Add defer attribute
    return str_replace(' src', ' defer src', $tag);
}, 10, 2);
