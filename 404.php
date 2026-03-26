<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package PerformancePro
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container mx-auto px-4 py-20">
        
        <div class="max-w-2xl mx-auto text-center">
            
            <!-- 404 Number -->
            <h1 class="text-9xl font-bold text-gray-200 mb-4">404</h1>
            
            <!-- Error Message -->
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                <?php esc_html_e('Page Not Found', 'performance-pro'); ?>
            </h2>
            
            <p class="text-xl text-gray-600 mb-8">
                <?php esc_html_e('Sorry, the page you are looking for could not be found.', 'performance-pro'); ?>
            </p>
            
            <!-- Search Form -->
            <div class="max-w-md mx-auto mb-8">
                <?php get_search_form(); ?>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo esc_url(home_url('/')); ?>" 
                   class="inline-block px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
                    <?php esc_html_e('Back to Home', 'performance-pro'); ?>
                </a>
                <a href="javascript:history.back()" 
                   class="inline-block px-8 py-3 bg-gray-200 hover:bg-gray-300 text-gray-900 font-semibold rounded-lg transition-colors">
                    <?php esc_html_e('Go Back', 'performance-pro'); ?>
                </a>
            </div>
            
            <!-- Helpful Links -->
            <div class="mt-12 pt-8 border-t border-gray-200">
                <h3 class="text-lg font-semibold mb-4">
                    <?php esc_html_e('You might be interested in:', 'performance-pro'); ?>
                </h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-left">
                    <?php
                    // Get recent posts
                    $recent_posts = wp_get_recent_posts([
                        'numberposts' => 3,
                        'post_status' => 'publish'
                    ]);
                    
                    foreach ($recent_posts as $post):
                    ?>
                        <a href="<?php echo get_permalink($post['ID']); ?>" 
                           class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                            <h4 class="font-semibold mb-2">
                                <?php echo esc_html($post['post_title']); ?>
                            </h4>
                            <p class="text-sm text-gray-600">
                                <?php echo get_the_date('', $post['ID']); ?>
                            </p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            
        </div>
        
    </div>
</main>

<?php
get_footer();
