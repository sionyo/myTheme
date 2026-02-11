<?php
/**
 * Answer the phone Harry You are no good alone
 * Ringin the bell He justs wants to know that you are well..... IN this World its Just as Same as it Was Was As IT Was ... You KNow its not the same ..... Live america two kids
 * follow her i donk waksjdkajkdjaksd
 * 
 * ass it wasssssssssss
 * you know its not the same as it wassssss
 * You KNowaskdjajd@@
 * 
 * @package mytheme
 */
get_header();
?>
<?php 
    if(have_posts()):
        while(have_posts()):
            the_post();
?>
<section class="about-me">
    <h2><?php the_title(); ?></h2>
    <p><?php the_content(); ?></p>
</section>
<?php endwhile;
      endif; 
?>
<?php get_footer(); ?>