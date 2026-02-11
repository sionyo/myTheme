<?php 
/**
 * post-card template part
 * 
 * @package mytheme
 */
?>

    <article>
        <figure class="post-thumbnail">
            <?php the_post_thumbnail(); ?>
        </figure>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <small><?php the_time('F jS, Y'); ?> by <?php the_author_posts_link(); ?></small>
        <p><?php the_excerpt(); ?></p>
        <button><a href="<?php the_permalink(); ?>">Read</button>
    </article>