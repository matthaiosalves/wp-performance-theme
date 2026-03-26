<?php
/**
 * The footer for our theme
 *
 * @package PerformancePro
 */
?>

    <footer id="colophon" class="site-footer bg-gray-900 text-white mt-auto">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                
                <!-- Footer Column 1 -->
                <div>
                    <h3 class="text-lg font-semibold mb-4"><?php bloginfo('name'); ?></h3>
                    <p class="text-gray-400">
                        <?php
                        $description = get_bloginfo('description', 'display');
                        echo $description ? esc_html($description) : 'High-performance WordPress theme';
                        ?>
                    </p>
                </div>

                <!-- Footer Column 2 -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer',
                        'menu_class' => 'space-y-2 text-gray-400',
                        'container' => false,
                        'fallback_cb' => false,
                    ]);
                    ?>
                </div>

                <!-- Footer Column 3 -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Connect</h3>
                    <div class="flex space-x-4">
                        <!-- Add your social links here -->
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>
                    &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. 
                    <?php esc_html_e('All rights reserved.', 'performance-pro'); ?>
                </p>
            </div>
        </div>
    </footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
