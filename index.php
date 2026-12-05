<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (along with style.css).
 *
 * @package Premium_Dandeli
 * @version 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main min-h-screen bg-stone-950 py-32 px-6">
    <div class="max-w-4xl mx-auto text-stone-100">
        <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();
                the_content();
            endwhile;
        else :
            ?>
            <div class="text-center py-20">
                <h1 class="font-serif text-4xl text-champagne-300 mb-4"><?php esc_html_e('Wilderness Awaits', 'premium-dandeli'); ?></h1>
                <p class="text-stone-400 font-light"><?php esc_html_e('Content is being prepared for this sanctuary view.', 'premium-dandeli'); ?></p>
            </div>
            <?php
        endif;
        ?>
    </div>
</main>

<?php
get_footer();
