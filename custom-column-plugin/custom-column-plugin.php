<?php
/**
 * Plugin Name: Custom Column Plugin
 * Description: Adds a custom column to posts list in WordPress admin.
 * Version: 1.0
 * Author: Your Name
 */

if (!defined('ABSPATH')) exit;

class Custom_Column_Plugin {

    public function __construct() {
        // Add custom column
        add_filter('manage_posts_columns', [$this, 'add_custom_column']);
        add_action('manage_posts_custom_column', [$this, 'show_custom_column'], 10, 2);
    }

    // Add custom column
    public function add_custom_column($columns) {
        $columns['custom_info'] = __('Custom Info', 'custom-column-plugin');
        return $columns;
    }

    // Display content in custom column
    public function show_custom_column($column, $post_id) {
        if ($column == 'custom_info') {
            $custom_value = get_post_meta($post_id, '_custom_info', true);
            echo $custom_value ? esc_html($custom_value) : __('No Info', 'custom-column-plugin');
        }
    }
}

// Initialize the plugin
new Custom_Column_Plugin();

// Optional: Add a meta box to save custom info
add_action('add_meta_boxes', function() {
    add_meta_box(
        'custom_info_meta_box',
        __('Custom Info', 'custom-column-plugin'),
        function($post) {
            $value = get_post_meta($post->ID, '_custom_info', true);
            ?>
            <label><?php _e('Enter custom info:', 'custom-column-plugin'); ?></label>
            <input type="text" name="custom_info" value="<?php echo esc_attr($value); ?>" style="width:100%;" />
            <?php
            wp_nonce_field('save_custom_info', 'custom_info_nonce');
        },
        'post',
        'side',
        'default'
    );
});

// Save meta box value
add_action('save_post', function($post_id) {
    if (!isset($_POST['custom_info_nonce']) || !wp_verify_nonce($_POST['custom_info_nonce'], 'save_custom_info')) {
        return;
    }
    if (isset($_POST['custom_info'])) {
        update_post_meta($post_id, '_custom_info', sanitize_text_field($_POST['custom_info']));
    }
});
