<?php
/**
 * Theme Setup
 * 
 * @package PerformancePro
 * @since 1.0.0
 */

namespace PerformancePro\Core;

class Setup
{
    /**
     * Initialize theme features
     */
    public static function init()
    {
        // Theme support features
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script'
        ]);
        add_theme_support('custom-logo');
        add_theme_support('align-wide');
        add_theme_support('responsive-embeds');
        
        // Register navigation menus
        register_nav_menus([
            'primary' => __('Primary Menu', 'performance-pro'),
            'footer' => __('Footer Menu', 'performance-pro'),
        ]);
        
        // Set content width
        if (!isset($GLOBALS['content_width'])) {
            $GLOBALS['content_width'] = 1200;
        }
        
        // Add editor styles
        add_theme_support('editor-styles');
        add_editor_style('dist/app.css');
    }
}
