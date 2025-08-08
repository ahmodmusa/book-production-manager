<?php
// Vendor Add/Edit Form, Save Logic, Stages Provided
if ( ! defined( 'ABSPATH' ) ) exit;

// Add meta box for vendor details
add_action('add_meta_boxes', function() {
    add_meta_box('bpm_vendor_details', __('Vendor Details', 'book-production-manager'), 'bpm_render_vendor_meta', 'bpm_vendor', 'normal', 'high');
});

function bpm_render_vendor_meta($post) {
    wp_nonce_field('bpm_save_vendor', 'bpm_vendor_nonce');
    $contact = get_post_meta($post->ID, '_bpm_vendor_contact', true);
    $stages = get_post_meta($post->ID, '_bpm_vendor_stages', true);
    // Stages from settings
    $settings_stages = get_option('bpm_stages', []);
    $available_stages = array_map(function($s){ return $s['name']; }, $settings_stages);
    ?>
    <table class="form-table">
        <tr><th><?php _e('Contact Info', 'book-production-manager'); ?></th>
            <td><input type="text" name="bpm_vendor_contact" value="<?php echo esc_attr($contact); ?>" style="width:300px;" /></td></tr>
        <tr><th><?php _e('Stages Provided', 'book-production-manager'); ?></th>
            <td><select name="bpm_vendor_stages[]" multiple style="width:220px;min-height:70px;">
                <?php foreach($available_stages as $stage): ?>
                    <option value="<?php echo esc_attr($stage); ?>" <?php if(is_array($stages) && in_array($stage,$stages)) echo 'selected'; ?>><?php echo esc_html($stage); ?></option>
                <?php endforeach; ?>
            </select></td></tr>
    </table>
    <?php
}

add_action('save_post_bpm_vendor', function($post_id) {
    if(!isset($_POST['bpm_vendor_nonce']) || !wp_verify_nonce($_POST['bpm_vendor_nonce'], 'bpm_save_vendor')) return;
    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if(!current_user_can('edit_post', $post_id)) return;
    update_post_meta($post_id, '_bpm_vendor_contact', sanitize_text_field($_POST['bpm_vendor_contact']));
    update_post_meta($post_id, '_bpm_vendor_stages', isset($_POST['bpm_vendor_stages']) ? array_map('sanitize_text_field', $_POST['bpm_vendor_stages']) : []);
});

// List columns: Vendor Name, Total Bill, Paid, Due
add_filter('manage_bpm_vendor_posts_columns', function($columns) {
    $columns['bpm_vendor_total_bill'] = __('Total Bill','book-production-manager');
    $columns['bpm_vendor_paid'] = __('Paid','book-production-manager');
    $columns['bpm_vendor_due'] = __('Due','book-production-manager');
    return $columns;
});
add_action('manage_bpm_vendor_posts_custom_column', function($column, $post_id) {
    if($column === 'bpm_vendor_total_bill') {
        echo number_format_i18n(floatval(get_post_meta($post_id, '_bpm_vendor_total_bill', true)),2);
    }
    if($column === 'bpm_vendor_paid') {
        echo number_format_i18n(floatval(get_post_meta($post_id, '_bpm_vendor_paid', true)),2);
    }
    if($column === 'bpm_vendor_due') {
        echo number_format_i18n(floatval(get_post_meta($post_id, '_bpm_vendor_due', true)),2);
    }
}, 10, 2);
