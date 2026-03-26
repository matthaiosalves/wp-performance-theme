<?php
/**
 * Hero Block Fields
 * 
 * ACF field definitions for the Hero block
 * 
 * @package PerformancePro
 * @since 1.0.0
 */

namespace PerformancePro\Fields;

class HeroFields
{
    /**
     * Register ACF fields for Hero block
     */
    public static function register()
    {
        if (!function_exists('acf_add_local_field_group')) {
            return;
        }
        
        acf_add_local_field_group([
            'key' => 'group_hero_block',
            'title' => 'Hero Block Fields',
            'fields' => [
                [
                    'key' => 'field_hero_title',
                    'label' => 'Title',
                    'name' => 'title',
                    'type' => 'text',
                    'instructions' => 'Enter the hero title',
                    'required' => 1,
                    'default_value' => 'Welcome to Our Site',
                    'placeholder' => 'Enter title...',
                    'maxlength' => 100,
                ],
                [
                    'key' => 'field_hero_subtitle',
                    'label' => 'Subtitle',
                    'name' => 'subtitle',
                    'type' => 'text',
                    'instructions' => 'Enter a subtitle (optional)',
                    'required' => 0,
                    'default_value' => '',
                    'placeholder' => 'Enter subtitle...',
                    'maxlength' => 150,
                ],
                [
                    'key' => 'field_hero_text',
                    'label' => 'Description',
                    'name' => 'text',
                    'type' => 'textarea',
                    'instructions' => 'Enter the hero description text',
                    'required' => 0,
                    'default_value' => 'Discover amazing features and benefits that will transform your experience.',
                    'placeholder' => 'Enter description...',
                    'maxlength' => 500,
                    'rows' => 4,
                ],
                [
                    'key' => 'field_hero_button_text',
                    'label' => 'Button Text',
                    'name' => 'button_text',
                    'type' => 'text',
                    'instructions' => 'Enter button text (leave empty to hide button)',
                    'required' => 0,
                    'default_value' => 'Get Started',
                    'placeholder' => 'Enter button text...',
                ],
                [
                    'key' => 'field_hero_button_url',
                    'label' => 'Button URL',
                    'name' => 'button_url',
                    'type' => 'url',
                    'instructions' => 'Enter button link URL',
                    'required' => 0,
                    'default_value' => '#',
                    'placeholder' => 'https://...',
                ],
                [
                    'key' => 'field_hero_background_image',
                    'label' => 'Background Image',
                    'name' => 'background_image',
                    'type' => 'image',
                    'instructions' => 'Upload a background image (optional)',
                    'required' => 0,
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                    'library' => 'all',
                ],
                [
                    'key' => 'field_hero_text_alignment',
                    'label' => 'Text Alignment',
                    'name' => 'text_alignment',
                    'type' => 'select',
                    'instructions' => 'Choose text alignment',
                    'required' => 0,
                    'choices' => [
                        'left' => 'Left',
                        'center' => 'Center',
                        'right' => 'Right',
                    ],
                    'default_value' => 'center',
                    'allow_null' => 0,
                    'multiple' => 0,
                    'ui' => 1,
                    'return_format' => 'value',
                ],
                [
                    'key' => 'field_hero_overlay_opacity',
                    'label' => 'Overlay Opacity',
                    'name' => 'overlay_opacity',
                    'type' => 'range',
                    'instructions' => 'Adjust background overlay darkness (0 = transparent, 100 = black)',
                    'required' => 0,
                    'default_value' => 50,
                    'min' => 0,
                    'max' => 100,
                    'step' => 5,
                    'append' => '%',
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'block',
                        'operator' => '==',
                        'value' => 'acf/hero',
                    ],
                ],
            ],
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'hide_on_screen' => '',
            'active' => true,
            'description' => '',
        ]);
    }
}
