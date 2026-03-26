<?php
/**
 * Asset Enqueue Manager
 * 
 * @package PerformancePro
 * @since 1.0.0
 */

namespace PerformancePro\Core;

class Enqueue
{
    /**
     * Get asset version based on file modification time for cache busting
     */
    private static function get_asset_version($file)
    {
        $file_path = THEME_PATH . $file;
        return file_exists($file_path) ? filemtime($file_path) : THEME_VERSION;
    }
    
    /**
     * Check if we're in development mode (Vite dev server)
     */
    private static function is_dev_mode()
    {
        // Check if Vite dev server is running by looking for the manifest
        $manifest_path = THEME_PATH . 'dist/.vite/manifest.json';
        return !file_exists($manifest_path) && defined('WP_DEBUG') && WP_DEBUG;
    }
    
    /**
     * Get Vite asset URL
     */
    private static function get_vite_asset($entry)
    {
        // In development, use Vite dev server
        if (self::is_dev_mode()) {
            return 'http://localhost:5173/' . $entry;
        }
        
        // In production, use manifest to get hashed filenames
        $manifest_path = THEME_PATH . 'dist/.vite/manifest.json';
        
        if (file_exists($manifest_path)) {
            $manifest = json_decode(file_get_contents($manifest_path), true);
            
            if (isset($manifest[$entry]['file'])) {
                return THEME_URL . 'dist/' . $manifest[$entry]['file'];
            }
        }
        
        // Fallback to direct file (non-hashed)
        return THEME_URL . 'dist/' . str_replace('resources/', '', $entry);
    }
    
    /**
     * Enqueue frontend assets
     */
    public static function frontend_assets()
    {
        // Main stylesheet
        wp_enqueue_style(
            'performance-pro-styles',
            self::get_vite_asset('resources/css/app.css'),
            [],
            self::get_asset_version('dist/app.css')
        );
        
        // Main JavaScript
        wp_enqueue_script(
            'performance-pro-scripts',
            self::get_vite_asset('resources/js/app.js'),
            [],
            self::get_asset_version('dist/app.js'),
            true
        );
        
        // Add Vite client in development mode
        if (self::is_dev_mode()) {
            wp_enqueue_script(
                'vite-client',
                'http://localhost:5173/@vite/client',
                [],
                null,
                false
            );
            wp_script_add_data('vite-client', 'type', 'module');
        }
        
        // Localize script with theme data
        wp_localize_script('performance-pro-scripts', 'themeData', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('theme-nonce'),
            'themeUrl' => THEME_URL,
        ]);
    }
    
    /**
     * Enqueue admin assets
     */
    public static function admin_assets()
    {
        // Admin-specific styles if needed
        // wp_enqueue_style('performance-pro-admin', THEME_URL . 'dist/admin.css', [], THEME_VERSION);
    }
}
