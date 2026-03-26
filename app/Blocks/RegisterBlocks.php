<?php
/**
 * Block Registration System
 * 
 * Automatically registers all ACF blocks from the /blocks directory
 * 
 * @package PerformancePro
 * @since 1.0.0
 */

namespace PerformancePro\Blocks;

class RegisterBlocks
{
    /**
     * Initialize block registration
     */
    public static function init()
    {
        // Check if ACF Pro is active
        if (!function_exists('acf_register_block_type')) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>';
                echo '<strong>Performance Pro Theme:</strong> ACF PRO is required for custom blocks to work.';
                echo '</p></div>';
            });
            return;
        }
        
        // Register all blocks from the blocks directory
        self::register_all_blocks();
    }
    
    /**
     * Scan and register all blocks from /blocks directory
     */
    private static function register_all_blocks()
    {
        $blocks_dir = THEME_PATH . 'blocks';
        
        if (!is_dir($blocks_dir)) {
            return;
        }
        
        // Scan for block directories
        $blocks = array_filter(glob($blocks_dir . '/*'), 'is_dir');
        
        foreach ($blocks as $block_path) {
            $block_name = basename($block_path);
            $block_json = $block_path . '/block.json';
            
            // Check if block.json exists
            if (file_exists($block_json)) {
                self::register_block($block_name, $block_path, $block_json);
            }
        }
    }
    
    /**
     * Register a single block
     */
    private static function register_block($block_name, $block_path, $block_json)
    {
        // Read block.json
        $block_config = json_decode(file_get_contents($block_json), true);
        
        if (!$block_config) {
            return;
        }
        
        // Prepare block settings
        $block_settings = [
            'name' => $block_config['name'] ?? 'performance-pro/' . $block_name,
            'title' => $block_config['title'] ?? ucfirst($block_name),
            'description' => $block_config['description'] ?? '',
            'category' => $block_config['category'] ?? 'formatting',
            'icon' => $block_config['icon'] ?? 'admin-generic',
            'keywords' => $block_config['keywords'] ?? [],
            'mode' => $block_config['mode'] ?? 'preview',
            'supports' => $block_config['supports'] ?? [
                'align' => true,
                'mode' => false,
                'jsx' => false,
            ],
            'render_callback' => function($block, $content = '', $is_preview = false, $post_id = 0) use ($block_path, $block_name) {
                self::render_block($block_path, $block_name, $block, $content, $is_preview, $post_id);
            },
            'enqueue_assets' => function() use ($block_path, $block_name) {
                self::enqueue_block_assets($block_path, $block_name);
            },
        ];
        
        // Add example if provided
        if (isset($block_config['example'])) {
            $block_settings['example'] = $block_config['example'];
        }
        
        // Register the block
        acf_register_block_type($block_settings);
        
        // Register ACF fields for this block
        self::register_block_fields($block_name);
    }
    
    /**
     * Render block template
     */
    private static function render_block($block_path, $block_name, $block, $content, $is_preview, $post_id)
    {
        $render_file = $block_path . '/render.php';
        
        if (!file_exists($render_file)) {
            echo '<p>Render file not found for block: ' . esc_html($block_name) . '</p>';
            return;
        }
        
        // Setup block data
        $id = 'block-' . $block['id'];
        $class_name = 'block-' . $block_name;
        
        if (!empty($block['className'])) {
            $class_name .= ' ' . $block['className'];
        }
        
        if (!empty($block['align'])) {
            $class_name .= ' align' . $block['align'];
        }
        
        // Make variables available to the template
        $data = [
            'id' => $id,
            'class' => $class_name,
            'block' => $block,
            'is_preview' => $is_preview,
            'post_id' => $post_id,
        ];
        
        // Extract data to make variables available in template
        extract($data);
        
        // Include the render template
        include $render_file;
    }
    
    /**
     * Enqueue block-specific assets
     */
    private static function enqueue_block_assets($block_path, $block_name)
    {
        // Check for block-specific CSS
        $css_file = $block_path . '/index.css';
        if (file_exists($css_file)) {
            wp_enqueue_style(
                'block-' . $block_name,
                THEME_URL . 'blocks/' . $block_name . '/index.css',
                [],
                filemtime($css_file)
            );
        }
        
        // Check for block-specific JS
        $js_file = $block_path . '/index.js';
        if (file_exists($js_file)) {
            wp_enqueue_script(
                'block-' . $block_name,
                THEME_URL . 'blocks/' . $block_name . '/index.js',
                [],
                filemtime($js_file),
                true
            );
        }
    }
    
    /**
     * Register ACF fields for a block
     */
    private static function register_block_fields($block_name)
    {
        // Convert block-name to BlockName for class lookup
        $class_name = str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $block_name)));
        $fields_class = "PerformancePro\\Fields\\{$class_name}Fields";
        
        // Check if fields class exists and has register method
        if (class_exists($fields_class) && method_exists($fields_class, 'register')) {
            call_user_func([$fields_class, 'register']);
        }
    }
}
