<?php
/**
 * register metaboxes
 * 
 * @package mytheme
 */
namespace  mytheme\Inc;

use mytheme\Inc\Traits\Singleton;

class metaboxes {
    use Singleton;
    protected function __construct() {
        
        //load class.
        $this->setup_hooks();
    }

    protected function setup_hooks() {
        // actions and filters
        add_action('add_meta_boxes', [$this, 'add_custom_meta_box']);
        add_action('save_post', [$this, 'save_post_meta_data']);
    }

    public function add_custom_meta_box( ) {
        $screens = ['post'];
        foreach ($screens as $screen) {
            add_meta_box(
                'hide-page-title',
                __('hide page title', 'mytheme'),
                [$this, 'custom_meta_box_html'],
                $screen,
                'side'
            );
        }
    }

    public function custom_meta_box_html( $post ) {
        $value = get_post_meta($post->ID, '_hide_page_title', 'mytheme');
        ?>
        <label for="mytheme-field"><?php esc_html_e('Hide the page title'); ?></label>
        <select name="mytheme-field" id="mytheme-field" class="postbox">
            <option value=""><?php esc_html_e('Select', 'mytheme');?></option>
            <option value="yes" <?php selected($value, 'yes'); ?>><?php esc_html_e('yes', 'mytheme');?></option>
            <option value="no" <?php selected($value, 'no'); ?>><?php esc_html_e('no', 'mytheme');?></option>
        </select>
        <?php
    }

    public function save_post_meta_data($post_id) {
        if ( array_key_exists('mytheme-field', $_POST)) {
            update_post_meta(
                $post_id,
                '_hide_page_title',
                $_POST['mytheme-field']
            );
        }
    }

}
?>
