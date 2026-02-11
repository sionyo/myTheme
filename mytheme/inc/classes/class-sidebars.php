<?php
/**
 * Theme-sidebars
 * 
 * @package mytheme
 */
namespace  mytheme\Inc;

use mytheme\Inc\Traits\Singleton;

class Sidebars {
    use Singleton;
    protected function __construct() {
        
        //load class.
        $this->setup_hooks();
    }

    protected function setup_hooks() {
        // actions and filters
        add_action('widgets_init', [$this, 'register_sidebars']);
    }

    public function register_sidebars() {
        register_sidebar([
		'name'          => __( 'Sidebar', 'mytheme' ),
		'id'            => 'sidebar-1',
        'description'   => 'Just a side bar man',
		'before_widget' => '<li id="%1$s" class="widget %2$s">',
		'after_widget'  => '</li>',
		'before_title'  => '<h2 class="widgettitle">',
		'after_title'   => '</h2>',
	]) ;

    }


}
?>
