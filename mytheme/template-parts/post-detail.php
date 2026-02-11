<?php
/**
 * post detail.php
 *  
 * @package mytheme
 */

?>

<article>
    <figure class="post-thumbnail">
        <?php the_post_thumbnail(); ?>
    </figure>
    <h1><?php the_title(); ?></h1>
    <small>
        <?php the_time('F j, Y'); ?>
        by <?php the_author_posts_link(); ?>
    </small>
    <?php the_content(); ?>

    <a href="<?php echo home_url(); ?>" class="back-home">← Back to Home</a>
</article>