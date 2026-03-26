<?php
/**
 * Custom search form
 *
 * @package PerformancePro
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="flex gap-2">
        <label class="sr-only" for="s">
            <?php esc_html_e('Search for:', 'performance-pro'); ?>
        </label>
        <input 
            type="search" 
            id="s"
            name="s" 
            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            placeholder="<?php echo esc_attr_x('Search...', 'placeholder', 'performance-pro'); ?>"
            value="<?php echo get_search_query(); ?>"
        >
        <button 
            type="submit" 
            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors"
        >
            <?php esc_html_e('Search', 'performance-pro'); ?>
        </button>
    </div>
</form>
