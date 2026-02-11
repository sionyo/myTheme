<?php
/**
 * bootstraps the theme
 * 
 * @package mytheme
 */
namespace mytheme\Inc;

use mytheme\Inc\Traits\Singleton;

class mytheme {
    use Singleton;

    protected function __construct() {
        
        //load class.
        Assets::get_instance();
        Menus::get_instance();
        metaboxes::get_instance();
        Sidebars::get_instance();

        $this->setup_hooks();
    }

    protected function setup_hooks() {
        // actions and filters
        add_action('after_setup_theme', [$this, 'setup_theme']);
    }

    public function setup_theme() {
        add_theme_support('title-tag');
        add_theme_support('custom-logo', [
            'header-text' => ['site-title', 'site-description'],
            'height' => 100,
            'width'  => 400,
            'flex-height' => true,
            'flex-width'  => true,
        ]);

        add_theme_support('custom-background', [
            'default-color' => '#fff',
            'default-image' => '',
        ]);

        add_theme_support('post-thumbnails');
        add_theme_support('customize-selective-refresh-widgets');
        add_theme_support('automatic-feed-links');

        add_theme_support(
            'html5',
            [
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'script',
                'style',
            ]
        );

        add_editor_style();
        add_theme_support('wp-blog-style');
        add_theme_support('align-wide');
    
    }

}
?>
