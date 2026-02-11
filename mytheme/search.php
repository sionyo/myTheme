<?php
/**
 * search template
 * 
 * @package mytheme
 */
get_header();
?>
<?php
    if (have_posts()):
?>
<header class="page-header">
    <h1 class="page-title">
        <?php
            printf(
                esc_html__('Search Results for: %s', 'mytheme'),
                '<span>' . get_search_query() . '</span>'
            );
            ?>
    </h1>
    </header> <!-- page header -->
<?php 
    while( have_posts() ):
            the_post();

        get_template_part('template-parts/content', 'search');

    endwhile;               
    else : ?>

<header class="page-header">
    <h1 class="page-title">
        <?php
            printf(
                esc_html__('Search Results for: %s', 'mytheme'),
                '<span>' . get_search_query() . '</span>'
            );
            ?>
    </h1>
    </header> <!-- page header -->

    <div class="no-results">
    <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'mytheme'); ?></p>

<?php endif ?>
<?php get_footer(); ?>