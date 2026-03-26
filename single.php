<?php
/**
 * The template for displaying single posts
 *
 * @package PerformancePro
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container mx-auto px-4 py-12">
        
        <?php while (have_posts()): the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('max-w-4xl mx-auto'); ?>>
                
                <header class="entry-header mb-8">
                    <?php the_title('<h1 class="text-4xl md:text-5xl font-bold mb-4">', '</h1>'); ?>
                    
                    <div class="flex items-center space-x-4 text-gray-600">
                        <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                        <span>•</span>
                        <span>By <?php the_author(); ?></span>
                    </div>
                </header>

                <?php if (has_post_thumbnail()): ?>
                    <div class="mb-8 rounded-lg overflow-hidden">
                        <?php the_post_thumbnail('large', ['class' => 'w-full h-auto']); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content prose prose-lg max-w-none">
                    <?php the_content(); ?>
                </div>

                <footer class="entry-footer mt-8 pt-8 border-t border-gray-200">
                    <?php
                    $tags = get_the_tags();
                    if ($tags):
                    ?>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($tags as $tag): ?>
                                <a href="<?php echo get_tag_link($tag); ?>" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-gray-200">
                                    <?php echo esc_html($tag->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </footer>

            </article>

            <?php
            // Navigation
            the_post_navigation([
                'prev_text' => '<span class="nav-subtitle">Previous:</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">Next:</span> <span class="nav-title">%title</span>',
            ]);
            ?>

        <?php endwhile; ?>
        
    </div>
</main>

<?php
get_footer();
