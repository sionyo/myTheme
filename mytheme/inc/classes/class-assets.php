<?php
/**
 * Enqueue the theme
 * 
 * @package mytheme
 */
namespace  mytheme\Inc;

use mytheme\Inc\Traits\Singleton;

class Assets {
    use Singleton;
    protected function __construct() {
        
        //load class.
        $this->setup_hooks();
    }

    protected function setup_hooks() {
        // actions and filters
        add_action('wp_enqueue_scripts', [$this, 'register_styles', ]);
        add_action('wp_enqueue_scripts', [$this, 'register_scripts']);
    }

    public function register_styles() {
        //register-styles
        wp_register_style('stylesheet', mytheme_DIR_URI . '/assets/css/main.css', [], '1.0', 'all');
        //enqueue-styles
        wp_enqueue_style('stylesheet');

    }
    public function register_scripts() {
        //register-scripts
        wp_register_script('main-js', mytheme_DIR_URI . '/assets/js/main.js',[], true);

        //enqueue-scripts
        wp_enqueue_script('main-js');
    }
}
?>
