<?php
/**
 * The main template file
 *
 * @package PerformancePro
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container mx-auto px-4 py-8">
        
        <?php if (have_posts()): ?>
            
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                <?php while (have_posts()): the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-lg shadow-md overflow-hidden'); ?>>
                        
                        <?php if (has_post_thumbnail()): ?>
                            <a href="<?php the_permalink(); ?>" class="block">
                                <?php the_post_thumbnail('large', ['class' => 'w-full h-48 object-cover']); ?>
                            </a>
                        <?php endif; ?>
                        
                        <div class="p-6">
                            <header class="entry-header mb-4">
                                <?php the_title(
                                    '<h2 class="text-2xl font-bold mb-2"><a href="' . esc_url(get_permalink()) . '" class="text-gray-900 hover:text-blue-600 transition-colors">',
                                    '</a></h2>'
                                ); ?>
                                
                                <div class="text-sm text-gray-600">
                                    <?php echo get_the_date(); ?> | <?php the_author(); ?>
                                </div>
                            </header>
                            
                            <div class="entry-content text-gray-700 mb-4">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <a href="<?php the_permalink(); ?>" class="text-blue-600 hover:text-blue-700 font-semibold">
                                Read More →
                            </a>
                        </div>
                        
                    </article>
                    
                <?php endwhile; ?>
            </div>
            
            <?php
            // Pagination
            the_posts_pagination([
                'mid_size' => 2,
                'prev_text' => '← Previous',
                'next_text' => 'Next →',
                'class' => 'mt-12',
            ]);
            ?>
            
        <?php else: ?>
            
            <div class="text-center py-12">
                <h1 class="text-3xl font-bold mb-4">Nothing Found</h1>
                <p class="text-gray-600">Sorry, no posts were found.</p>
            </div>
            
        <?php endif; ?>
        
    </div>
</main>

<?php
get_footer();
