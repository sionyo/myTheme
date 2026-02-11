<?php
/**
 * single-post page
 * 
 * @package my-theme
 * 
 */
get_header();
?>
<section class="sinlge-post">
<?php 
    if (have_posts()):
        while( have_posts()):
            the_post();       
?>
<?php get_template_part('template-parts\post-detail');?>

<?php endwhile; ?>
<?php endif; ?>

<?php
    wp_link_pages([
        'before' => '<div class="page-links">' . esc_html__( 'pages:', 'mytheme'),
        'after'  => '</div>'
    ]);
?>
</section>
<?php
previous_post_link();
next_post_link();
?>
<?php get_footer(); 