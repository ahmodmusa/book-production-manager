<?php
// Book Receiving: partial receipts, waste, print order linkage
if ( ! defined( 'ABSPATH' ) ) exit;

// (Removed) Book Receiving meta box on Print Order edit page. Book Receiving is now managed only from the dedicated admin page.

function bpm_render_book_receiving($post) {
    wp_nonce_field('bpm_save_book_receiving', 'bpm_book_receiving_nonce');
    $receipts = get_post_meta($post->ID, '_bpm_book_receipts', true);
    if(!is_array($receipts)) $receipts = [];
    ?>
    <table class="wp-list-table widefat fixed striped">
        <thead><tr><th><?php _e('Date','book-production-manager'); ?></th><th><?php _e('Quantity','book-production-manager'); ?></th><th></th></tr></thead>
        <tbody id="bpm_receipts_rows">
        <?php foreach($receipts as $i=>$r): ?>
            <tr>
                <td><input type="date" name="bpm_receipts[<?php echo $i; ?>][date]" value="<?php echo esc_attr($r['date']); ?>" /></td>
                <td><input type="number" name="bpm_receipts[<?php echo $i; ?>][qty]" value="<?php echo esc_attr($r['qty']); ?>" min="1" style="width:80px;" /></td>
                <td><button type="button" class="bpm-remove-receipt">Remove</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <button type="button" id="bpm-add-receipt">Add Receipt</button>
    <script>
    jQuery(function($){
        $('#bpm-add-receipt').on('click',function(){
            var $rows = $('#bpm_receipts_rows');
            var i = $rows.children().length;
            $rows.append('<tr>'+
                '<td><input type="date" name="bpm_receipts['+i+'][date]" /></td>'+
                '<td><input type="number" name="bpm_receipts['+i+'][qty]" min="1" style="width:80px;" /></td>'+
                '<td><button type="button" class="bpm-remove-receipt">Remove</button></td>'+
            '</tr>');
        });
        $('#bpm_receipts_rows').on('click','.bpm-remove-receipt',function(){
            $(this).closest('tr').remove();
        });
    });
    </script>
    <?php
}

add_action('save_post_bpm_print_order', function($post_id) {
    if(!isset($_POST['bpm_book_receiving_nonce']) || !wp_verify_nonce($_POST['bpm_book_receiving_nonce'], 'bpm_save_book_receiving')) return;
    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if(!current_user_can('edit_post', $post_id)) return;
    $receipts = isset($_POST['bpm_receipts']) ? $_POST['bpm_receipts'] : [];
    update_post_meta($post_id, '_bpm_book_receipts', $receipts);
    // Calculate total received and waste
    $qty = intval(get_post_meta($post_id, '_bpm_print_order_qty', true));
    $received = 0;
    foreach($receipts as $r) { $received += intval($r['qty']); }
    $waste = max(0, $qty - $received);
    update_post_meta($post_id, '_bpm_print_order_received_qty', $received);
    update_post_meta($post_id, '_bpm_print_order_waste', $waste);
});

// Show received qty and waste in print orders list
add_filter('manage_bpm_print_order_posts_columns', function($cols) {
    $cols['bpm_received_qty'] = __('Received','book-production-manager');
    $cols['bpm_waste'] = __('Waste','book-production-manager');
    return $cols;
});
add_action('manage_bpm_print_order_posts_custom_column', function($col,$post_id) {
    if($col==='bpm_received_qty') {
        echo esc_html(get_post_meta($post_id,'_bpm_print_order_received_qty',true));
    }
    if($col==='bpm_waste') {
        echo esc_html(get_post_meta($post_id,'_bpm_print_order_waste',true));
    }
},10,2);
