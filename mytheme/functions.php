<?php
/**
 * Theme functions
 * 
 * @package mytheme
 */

if ( ! defined( 'mytheme_DIR_PATH')) {
    define('mytheme_DIR_PATH', untrailingslashit( get_template_directory() ));
}

if ( ! defined('mytheme_DIR_URI')) {
    define('mytheme_DIR_URI', untrailingslashit(get_template_directory_uri()));
}

require_once mytheme_DIR_PATH . '/inc/helpers/autoloader.php';
require_once mytheme_DIR_PATH . '/inc/helpers/template-tags.php';

function mytheme_get_theme_instance() {
    \mytheme\Inc\mytheme::get_instance();
}

mytheme_get_theme_instance();



?>