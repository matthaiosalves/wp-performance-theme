<?php
/**
 * The template for displaying search results
 *
 * @package PerformancePro
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container mx-auto px-4 py-12">
        
        <header class="page-header mb-8">
            <h1 class="text-4xl font-bold mb-2">
                <?php
                printf(
                    esc_html__('Search Results for: %s', 'performance-pro'),
                    '<span class="text-blue-600">' . get_search_query() . '</span>'
                );
                ?>
            </h1>
            
            <?php
            global $wp_query;
            $total_results = $wp_query->found_posts;
            ?>
            <p class="text-gray-600">
                <?php printf(esc_html(_n('%s result found', '%s results found', $total_results, 'performance-pro')), number_format_i18n($total_results)); ?>
            </p>
        </header>

        <?php if (have_posts()): ?>
            
            <div class="space-y-6">
                <?php while (have_posts()): the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow'); ?>>
                        
                        <header class="entry-header mb-3">
                            <?php the_title(
                                '<h2 class="text-2xl font-bold mb-2"><a href="' . esc_url(get_permalink()) . '" class="text-gray-900 hover:text-blue-600 transition-colors">',
                                '</a></h2>'
                            ); ?>
                            
                            <div class="text-sm text-gray-600">
                                <?php echo get_the_date(); ?> | <?php the_author(); ?>
                            </div>
                        </header>

                        <div class="entry-summary text-gray-700">
                            <?php the_excerpt(); ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="text-blue-600 hover:text-blue-700 font-semibold">
                            <?php esc_html_e('Read More →', 'performance-pro'); ?>
                        </a>
                        
                    </article>
                    
                <?php endwhile; ?>
            </div>
            
            <?php
            the_posts_pagination([
                'mid_size' => 2,
                'prev_text' => '← ' . __('Previous', 'performance-pro'),
                'next_text' => __('Next', 'performance-pro') . ' →',
                'class' => 'mt-12',
            ]);
            ?>
            
        <?php else: ?>
            
            <div class="bg-gray-50 rounded-lg p-12 text-center">
                <h2 class="text-2xl font-bold mb-4">
                    <?php esc_html_e('Nothing Found', 'performance-pro'); ?>
                </h2>
                <p class="text-gray-600 mb-6">
                    <?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with different keywords.', 'performance-pro'); ?>
                </p>
                
                <div class="max-w-md mx-auto">
                    <?php get_search_form(); ?>
                </div>
            </div>
            
        <?php endif; ?>
        
    </div>
</main>

<?php
get_footer();
