<?php
/**
 * Hero Block Template
 * 
 * @package PerformancePro
 * @var string $id Block ID
 * @var string $class Block classes
 * @var array $block Block data
 * @var bool $is_preview Preview mode
 */

// Get ACF fields
$title = get_field('title') ?: 'Welcome to Our Site';
$subtitle = get_field('subtitle');
$text = get_field('text') ?: 'Discover amazing features and benefits.';
$button_text = get_field('button_text');
$button_url = get_field('button_url');
$background_image = get_field('background_image');
$text_alignment = get_field('text_alignment') ?: 'center';
$overlay_opacity = get_field('overlay_opacity') ?: 50;

// Build alignment classes
$alignment_classes = [
    'left' => 'text-left items-start',
    'center' => 'text-center items-center',
    'right' => 'text-right items-end',
];

$align_class = $alignment_classes[$text_alignment] ?? $alignment_classes['center'];

// Build background styles
$background_style = '';
if ($background_image && !empty($background_image['url'])) {
    $background_style = sprintf(
        'background-image: url(%s);',
        esc_url($background_image['url'])
    );
}

// Calculate overlay opacity (convert 0-100 to 0-1)
$overlay_alpha = $overlay_opacity / 100;
?>

<section 
    id="<?php echo esc_attr($id); ?>" 
    class="<?php echo esc_attr($class); ?> hero-block relative overflow-hidden"
>
    <!-- Background Image (if set) -->
    <?php if ($background_style): ?>
        <div 
            class="absolute inset-0 bg-cover bg-center bg-no-repeat"
            style="<?php echo esc_attr($background_style); ?>"
            aria-hidden="true"
        ></div>
        
        <!-- Overlay -->
        <div 
            class="absolute inset-0 bg-black"
            style="opacity: <?php echo esc_attr($overlay_alpha); ?>;"
            aria-hidden="true"
        ></div>
    <?php endif; ?>
    
    <!-- Content Container -->
    <div class="relative z-10 container mx-auto px-4 py-20 md:py-32">
        <div class="max-w-4xl mx-auto flex flex-col <?php echo esc_attr($align_class); ?> gap-6">
            
            <?php if ($subtitle): ?>
                <p class="text-sm md:text-base font-semibold uppercase tracking-wider <?php echo $background_image ? 'text-blue-300' : 'text-blue-600'; ?>">
                    <?php echo esc_html($subtitle); ?>
                </p>
            <?php endif; ?>
            
            <?php if ($title): ?>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight <?php echo $background_image ? 'text-white' : 'text-gray-900'; ?>">
                    <?php echo esc_html($title); ?>
                </h1>
            <?php endif; ?>
            
            <?php if ($text): ?>
                <p class="text-lg md:text-xl leading-relaxed <?php echo $background_image ? 'text-gray-200' : 'text-gray-600'; ?> max-w-2xl">
                    <?php echo nl2br(esc_html($text)); ?>
                </p>
            <?php endif; ?>
            
            <?php if ($button_text && $button_url): ?>
                <div class="mt-4">
                    <a 
                        href="<?php echo esc_url($button_url); ?>" 
                        class="inline-block px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors duration-200 shadow-lg hover:shadow-xl"
                    >
                        <?php echo esc_html($button_text); ?>
                    </a>
                </div>
            <?php endif; ?>
            
        </div>
    </div>
</section>
