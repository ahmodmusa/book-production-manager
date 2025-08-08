<?php
// Billing Add Payment, Save Logic, Payment History
if ( ! defined( 'ABSPATH' ) ) exit;

// Add meta box for billing/payment entry
add_action('add_meta_boxes', function() {
    add_meta_box('bpm_billing_details', __('Payment Entry', 'book-production-manager'), 'bpm_render_billing_meta', 'bpm_billing', 'normal', 'high');
});

function bpm_render_billing_meta($post) {
    wp_nonce_field('bpm_save_billing', 'bpm_billing_nonce');
    $vendor_id = get_post_meta($post->ID, '_bpm_billing_vendor_id', true);
    $amount = get_post_meta($post->ID, '_bpm_billing_amount', true);
    $date = get_post_meta($post->ID, '_bpm_billing_date', true);
    $notes = get_post_meta($post->ID, '_bpm_billing_notes', true);
    // Vendors list
    $vendors = get_posts(['post_type'=>'bpm_vendor','numberposts'=>-1,'post_status'=>'publish']);
    ?>
    <table class="form-table">
        <tr><th><label for="bpm_billing_vendor_id"><?php _e('Vendor', 'book-production-manager'); ?></label></th>
            <td><select name="bpm_billing_vendor_id" id="bpm_billing_vendor_id">
                <option value="">--</option>
                <?php foreach($vendors as $vendor): ?>
                    <option value="<?php echo $vendor->ID; ?>" <?php selected($vendor_id, $vendor->ID); ?>><?php echo esc_html($vendor->post_title); ?></option>
                <?php endforeach; ?>
            </select></td></tr>
        <tr><th><?php _e('Amount Paid', 'book-production-manager'); ?></th>
            <td><input type="number" name="bpm_billing_amount" value="<?php echo esc_attr($amount); ?>" min="0" step="0.01" style="width:100px;" /></td></tr>
        <tr><th><?php _e('Payment Date', 'book-production-manager'); ?></th>
            <td><input type="date" name="bpm_billing_date" value="<?php echo esc_attr($date); ?>" /></td></tr>
        <tr><th><?php _e('Notes', 'book-production-manager'); ?></th>
            <td><textarea name="bpm_billing_notes" rows="2" style="width:98%;"><?php echo esc_textarea($notes); ?></textarea></td></tr>
    </table>
    <?php
}

add_action('save_post_bpm_billing', function($post_id) {
    if(!isset($_POST['bpm_billing_nonce']) || !wp_verify_nonce($_POST['bpm_billing_nonce'], 'bpm_save_billing')) return;
    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if(!current_user_can('edit_post', $post_id)) return;
    $vendor_id = intval($_POST['bpm_billing_vendor_id']);
    $amount = floatval($_POST['bpm_billing_amount']);
    update_post_meta($post_id, '_bpm_billing_vendor_id', $vendor_id);
    update_post_meta($post_id, '_bpm_billing_amount', $amount);
    update_post_meta($post_id, '_bpm_billing_date', sanitize_text_field($_POST['bpm_billing_date']));
    update_post_meta($post_id, '_bpm_billing_notes', sanitize_textarea_field($_POST['bpm_billing_notes']));
    // Update vendor paid and due
    if($vendor_id && $amount > 0) {
        $paid = get_post_meta($vendor_id, '_bpm_vendor_paid', true);
        $paid = floatval($paid) + $amount;
        update_post_meta($vendor_id, '_bpm_vendor_paid', $paid);
        $due = get_post_meta($vendor_id, '_bpm_vendor_due', true);
        $due = floatval($due) - $amount;
        update_post_meta($vendor_id, '_bpm_vendor_due', max(0,$due));
    }
});

// Show payment history in vendor detail (hook for template or admin UI)
