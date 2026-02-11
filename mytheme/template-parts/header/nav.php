<?php
/**
 * Header navigation template
 * 
 * @package mytheme
 */
?>

<nav>
<h1>Simon's Bakery</a></h1>
    <?php get_search_form(); ?>
    <?php
    wp_nav_menu([
        'theme_location' => 'mytheme-header-menu',
        'container_class' => 'wp-nav-menus',
    ]);
    ?>
</nav>
