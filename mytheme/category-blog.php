<?php 
    /**
     *  Template for displaying the recipies category
     */
get_header();
?>
<section class="main">
<section class="card-container">
<?php 
    if (have_posts()):
        while( have_posts()):
            the_post();       
?>
    
<?php get_template_part('template-parts\post-card'); ?>
    
<?php endwhile; else: ?>
    <h2> no posts yet ... </h2>
<?php endif; 
?>
</section>
<section class="sidebar">
    <?php get_sidebar(); ?>
</section>
</section>
<?php mytheme_pagination(); ?>
<?php get_footer(); 
