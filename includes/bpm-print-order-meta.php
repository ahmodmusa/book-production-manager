<?php
// Print Order Add/Edit Form, Save Logic, Paper Usage, Stock, Vendor Due, Approval
if ( ! defined( 'ABSPATH' ) ) exit;

// Add meta box
add_action('add_meta_boxes', function() {
    add_meta_box('bpm_print_order_details', __('Print Order Details', 'book-production-manager'), 'bpm_render_print_order_meta', 'bpm_print_order', 'normal', 'high');
});

function bpm_render_print_order_meta($post) {
    // Load stage list from settings
    $stage_options = get_option('bpm_stages', []);
    wp_nonce_field('bpm_save_print_order', 'bpm_print_order_nonce');
    $book_id = get_post_meta($post->ID, '_bpm_print_order_book_id', true);
    $binding = get_post_meta($post->ID, '_bpm_print_order_binding', true);
    $flap = get_post_meta($post->ID, '_bpm_print_order_flap', true);
    $jacket = get_post_meta($post->ID, '_bpm_print_order_jacket', true);
    $qty = get_post_meta($post->ID, '_bpm_print_order_qty', true);
    $stages = get_post_meta($post->ID, '_bpm_print_order_stages', true);
    // Pass stage names to JS for repeater dropdowns
    $stage_names = array_map(function($s){ return $s['name']; }, $stage_options);
    $vendors = get_posts(['post_type'=>'bpm_vendor','numberposts'=>-1,'post_status'=>'publish']);

    $other_costs = get_post_meta($post->ID, '_bpm_print_order_other_costs', true);
    $total_cost = get_post_meta($post->ID, '_bpm_print_order_total_cost', true);
    $cost_per_book = get_post_meta($post->ID, '_bpm_print_order_cost_per_book', true);
    $status = get_post_meta($post->ID, '_bpm_print_order_status', true);
    $received_qty = get_post_meta($post->ID, '_bpm_print_order_received_qty', true);
    $waste = get_post_meta($post->ID, '_bpm_print_order_waste', true);
    $approved = get_post_meta($post->ID, '_bpm_print_order_approved', true);
    // Books dropdown
    $books = get_posts(['post_type'=>'bpm_book','numberposts'=>-1,'post_status'=>'publish']);
    ?>
    <table class="form-table">
        <tr><th><label for="bpm_book_id"><?php _e('Book', 'book-production-manager'); ?></label></th>
            <td><select name="bpm_book_id" id="bpm_book_id">
                <option value="">--</option>
                <?php foreach($books as $book): ?>
                    <option value="<?php echo $book->ID; ?>" <?php selected($book_id, $book->ID); ?>><?php echo esc_html($book->post_title); ?></option>
                <?php endforeach; ?>
            </select></td></tr>
        <tr><th><?php _e('Binding Type', 'book-production-manager'); ?></th>
            <td><select name="bpm_binding" id="bpm_binding">
                <option value="paperback" <?php selected($binding, 'paperback'); ?>><?php _e('Paperback','book-production-manager'); ?></option>
                <option value="hardcover" <?php selected($binding, 'hardcover'); ?>><?php _e('Hardcover','book-production-manager'); ?></option>
            </select></td></tr>
        <tr><th><?php _e('Flap', 'book-production-manager'); ?></th>
            <td><select name="bpm_flap" id="bpm_flap">
                <option value="no" <?php selected($flap, 'no'); ?>><?php _e('No','book-production-manager'); ?></option>
                <option value="yes" <?php selected($flap, 'yes'); ?>><?php _e('Yes','book-production-manager'); ?></option>
            </select></td></tr>
        <tr class="bpm-jacket-row" style="display:none;"><th><?php _e('Jacket', 'book-production-manager'); ?></th>
            <td><select name="bpm_jacket" id="bpm_jacket">
                <option value="no" <?php selected($jacket, 'no'); ?>><?php _e('No','book-production-manager'); ?></option>
                <option value="yes" <?php selected($jacket, 'yes'); ?>><?php _e('Yes','book-production-manager'); ?></option>
            </select></td></tr>
        <tr><th><?php _e('Copy Quantity', 'book-production-manager'); ?></th>
            <td><input type="number" name="bpm_qty" id="bpm_qty" value="<?php echo esc_attr($qty); ?>" min="1" style="width:100px;" /></td></tr>
        <tr><th><?php _e('Paper Usage', 'book-production-manager'); ?></th>
            <td><div id="bpm_paper_usage"></div></td></tr>
        <tr><th><?php _e('Stages', 'book-production-manager'); ?></th>
            <td><div id="bpm_stages_repeater"></div></td></tr>
        <tr><th><?php _e('Other Costs', 'book-production-manager'); ?></th>
            <td><div id="bpm_other_costs_repeater"></div></td></tr>
        <tr><th><?php _e('Total Cost', 'book-production-manager'); ?></th>
            <td><input type="text" name="bpm_total_cost" id="bpm_total_cost" value="<?php echo esc_attr($total_cost); ?>" readonly style="width:100px;" /></td></tr>
        <tr><th><?php _e('Cost Per Book', 'book-production-manager'); ?></th>
            <td><input type="text" name="bpm_cost_per_book" id="bpm_cost_per_book" value="<?php echo esc_attr($cost_per_book); ?>" readonly style="width:100px;" /></td></tr>
        <tr><th><?php _e('Status', 'book-production-manager'); ?></th>
            <td><select name="bpm_status" id="bpm_status">
                <option value="pending" <?php selected($status, 'pending'); ?>><?php _e('Pending','book-production-manager'); ?></option>
                <option value="processing" <?php selected($status, 'processing'); ?>><?php _e('Processing','book-production-manager'); ?></option>
                <option value="completed" <?php selected($status, 'completed'); ?>><?php _e('Completed','book-production-manager'); ?></option>
            </select></td></tr>
        <tr><th><?php _e('Total Received', 'book-production-manager'); ?></th>
            <td><input type="number" name="bpm_received_qty" id="bpm_received_qty" value="<?php echo esc_attr($received_qty); ?>" min="0" style="width:100px;" /></td></tr>
        <tr><th><?php _e('Waste', 'book-production-manager'); ?></th>
            <td><input type="text" name="bpm_waste" id="bpm_waste" value="<?php echo esc_attr($waste); ?>" readonly style="width:100px;" /></td></tr>
        <tr><th><?php _e('Admin Approval', 'book-production-manager'); ?></th>
            <td><input type="checkbox" name="bpm_approved" id="bpm_approved" value="1" <?php checked($approved, '1'); ?> /> <?php _e('Approve before saving','book-production-manager'); ?></td></tr>
    </table>
    <script>
window.bpmPrintOrderMeta = window.bpmPrintOrderMeta || {};
window.bpmPrintOrderMeta.stages = <?php echo json_encode($stages ? $stages : []); ?>;
window.bpmPrintOrderMeta.other_costs = <?php echo json_encode($other_costs ? $other_costs : []); ?>;
window.bpmPrintOrderMeta.stage_names = <?php echo json_encode($stage_names); ?>;
window.bpmPrintOrderMeta.vendors = <?php echo json_encode(array_map(function($v){
    $stages = get_post_meta($v->ID, '_bpm_vendor_stages', true);
    if(!is_array($stages)) $stages = [];
    return [
        'id'=>$v->ID,
        'name'=>$v->post_title,
        'stages'=>$stages
    ];
}, $vendors)); ?>;
</script>
    <?php
    // Enqueue admin JS for dynamic UI
    wp_enqueue_script('bpm-print-order-admin', plugins_url('../assets/bpm-print-order-admin.js', __FILE__), ['jquery'], null, true);
    wp_enqueue_style('bpm-print-order-admin', plugins_url('../assets/bpm-print-order-admin.css', __FILE__));
}

// Save logic
add_action('save_post_bpm_print_order', function($post_id) {
    // Automate post_title: Book Name - Print Order #N
    $book_id = isset($_POST['bpm_book_id']) ? intval($_POST['bpm_book_id']) : 0;
    $book_title = $book_id ? get_the_title($book_id) : '';
    // Find print number (count previous orders for this book)
    $number = 1;
    if($book_id) {
        $args = array(
            'post_type' => 'bpm_print_order',
            'post_status' => 'publish',
            'meta_query' => array(
                array('key'=>'_bpm_print_order_book_id','value'=>$book_id,'compare'=>'=')
            ),
            'fields'=>'ids',
            'posts_per_page'=>-1,
            'exclude'=>array($post_id),
        );
        $orders = get_posts($args);
        $number = count($orders) + 1;
    }
    $auto_title = $book_title ? ($book_title.' - Print Order #'.$number) : 'Print Order';
    // Update post title if not set or if auto title is different
    $current_post = get_post($post_id);
    if($current_post && ($current_post->post_title==='' || $current_post->post_title!=$auto_title)) {
        remove_action('save_post_bpm_print_order', __FUNCTION__); // Prevent infinite loop
        wp_update_post(['ID'=>$post_id,'post_title'=>$auto_title]);
        add_action('save_post_bpm_print_order', __FUNCTION__);
    }
    if(!isset($_POST['bpm_print_order_nonce']) || !wp_verify_nonce($_POST['bpm_print_order_nonce'], 'bpm_save_print_order')) return;
    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if(!current_user_can('edit_post', $post_id)) return;
    // Gather and save all fields
    update_post_meta($post_id, '_bpm_print_order_book_id', intval($_POST['bpm_book_id']));
    update_post_meta($post_id, '_bpm_print_order_binding', sanitize_text_field($_POST['bpm_binding']));
    update_post_meta($post_id, '_bpm_print_order_flap', sanitize_text_field($_POST['bpm_flap']));
    update_post_meta($post_id, '_bpm_print_order_jacket', sanitize_text_field($_POST['bpm_jacket']));
    update_post_meta($post_id, '_bpm_print_order_qty', intval($_POST['bpm_qty']));
    update_post_meta($post_id, '_bpm_print_order_stages', isset($_POST['bpm_stages']) ? $_POST['bpm_stages'] : []);
    update_post_meta($post_id, '_bpm_print_order_other_costs', isset($_POST['bpm_other_costs']) ? $_POST['bpm_other_costs'] : []);
    update_post_meta($post_id, '_bpm_print_order_total_cost', floatval($_POST['bpm_total_cost']));
    update_post_meta($post_id, '_bpm_print_order_cost_per_book', floatval($_POST['bpm_cost_per_book']));
    update_post_meta($post_id, '_bpm_print_order_status', sanitize_text_field($_POST['bpm_status']));
    update_post_meta($post_id, '_bpm_print_order_received_qty', intval($_POST['bpm_received_qty']));
    update_post_meta($post_id, '_bpm_print_order_waste', floatval($_POST['bpm_waste']));
    update_post_meta($post_id, '_bpm_print_order_approved', isset($_POST['bpm_approved']) ? '1' : '0');
    // Waste calculation
    $qty = intval($_POST['bpm_qty']);
    $received = intval($_POST['bpm_received_qty']);
    $waste = max(0, $qty - $received);
    update_post_meta($post_id, '_bpm_print_order_waste', $waste);
    // Vendor due update (if any stage is due)
    if(isset($_POST['bpm_stages']) && is_array($_POST['bpm_stages'])) {
        foreach($_POST['bpm_stages'] as $stage) {
            if(isset($stage['vendor']) && isset($stage['payment_status']) && $stage['payment_status']==='due') {
                $vendor_id = intval($stage['vendor']);
                $amount = floatval($stage['amount']);
                $current_due = get_post_meta($vendor_id, '_bpm_vendor_due', true);
                $current_due = floatval($current_due);
                update_post_meta($vendor_id, '_bpm_vendor_due', $current_due + $amount);
            }
        }
    }
    // Paper stock deduction (pseudo: implement actual logic)
    // TODO: Deduct paper stock, show admin notice if insufficient
});
