<?php
/**
 * Template part for displaying search results page
 */
?>
<article class="search-result" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
  <header class="entry-header">
        <?php the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>'); ?>
        
        <?php if ('post' === get_post_type()) : ?>
            <div class="entry-meta">
                <?php
                // Post meta
                echo '<span class="posted-on">' . get_the_date() . '</span>';
                echo '<span class="byline"> by ' . get_the_author() . '</span>';
                ?>
            </div>
        <?php endif; ?>
    </header>
    <div class="entry-summary">
        <?php the_excerpt(); // Use excerpt for search results ?>
    </div>

</article>