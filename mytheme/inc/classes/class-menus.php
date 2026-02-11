<?php
/**
 * Register menus
 * 
 * @package mytheme
 */
namespace  mytheme\Inc;

use mytheme\Inc\Traits\Singleton;

class Menus {
    use Singleton;
    protected function __construct() {
        
        //load class.
        $this->setup_hooks();
    }

    protected function setup_hooks() {
        // actions and filters
        add_action('init', [$this, 'register_menus']);
    }

    public function register_menus() {
        register_nav_menus([
            'mytheme-header-menu' => esc_html__('Header Menu', 'mytheme'),
            'mytheme-footer-menu' => esc_html__('Footer Menu', 'mytheme'),

        ]);
    }

}
?>
