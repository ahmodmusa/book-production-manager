<?php
// Book Receiving Add/Edit Entry Page
if ( ! defined( 'ABSPATH' ) ) exit;

function bpm_render_book_receiving_entry() {
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    if (!$order_id) {
        echo '<div class="notice notice-error"><p>' . esc_html__('No Print Order selected.', 'book-production-manager') . '</p></div>';
        return;
    }
    $order = get_post($order_id);
    if (!$order || $order->post_type !== 'bpm_print_order') {
        echo '<div class="notice notice-error"><p>' . esc_html__('Invalid Print Order.', 'book-production-manager') . '</p></div>';
        return;
    }
    $book_id = get_post_meta($order_id, '_bpm_print_order_book_id', true);
    $book_title = $book_id ? get_the_title($book_id) : __('N/A','book-production-manager');
    $qty = get_post_meta($order_id, '_bpm_print_order_qty', true);
    $receipts = get_post_meta($order_id, '_bpm_book_receipts', true);
    if(!is_array($receipts)) $receipts = [];

    // Handle form submission
    if (isset($_POST['bpm_save_receiving_entry'])) {
        check_admin_referer('bpm_save_receiving_entry');
        $receipts = isset($_POST['bpm_receipts']) ? $_POST['bpm_receipts'] : [];
        update_post_meta($order_id, '_bpm_book_receipts', $receipts);
        // Update total received and waste
        $received = 0;
        foreach($receipts as $r) { $received += intval($r['qty']); }
        $waste = max(0, intval($qty) - $received);
        update_post_meta($order_id, '_bpm_print_order_received_qty', $received);
        update_post_meta($order_id, '_bpm_print_order_waste', $waste);
        echo '<div class="notice notice-success"><p>' . esc_html__('Receiving entry updated.', 'book-production-manager') . '</p></div>';
        // Refresh receipts
        $receipts = get_post_meta($order_id, '_bpm_book_receipts', true);
        if(!is_array($receipts)) $receipts = [];
    }

    echo '<div class="wrap bpm-book-receiving-entry"><h1>' . esc_html__('Edit Book Receiving', 'book-production-manager') . '</h1>';
    echo '<p><b>' . esc_html__('Print Order:', 'book-production-manager') . '</b> ' . esc_html($order->post_title) . '<br>';
    echo '<b>' . esc_html__('Book:', 'book-production-manager') . '</b> ' . esc_html($book_title) . '<br>';
    echo '<b>' . esc_html__('Print Qty:', 'book-production-manager') . '</b> ' . esc_html($qty) . '</p>';
    echo '<form method="post">';
    wp_nonce_field('bpm_save_receiving_entry');
    echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th>' . esc_html__('Date','book-production-manager') . '</th><th>' . esc_html__('Quantity','book-production-manager') . '</th><th></th></tr></thead><tbody id="bpm_receipts_rows">';
    foreach($receipts as $i=>$r) {
        echo '<tr>';
        echo '<td><input type="date" name="bpm_receipts['.$i.'][date]" value="'.esc_attr($r['date']).'" /></td>';
        echo '<td><input type="number" name="bpm_receipts['.$i.'][qty]" value="'.esc_attr($r['qty']).'" min="1" style="width:80px;" /></td>';
        echo '<td><button type="button" class="bpm-remove-receipt">Remove</button></td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
    echo '<button type="button" id="bpm-add-receipt" class="button">' . esc_html__('Add Receipt','book-production-manager') . '</button>';
    echo '<br><br><input type="submit" name="bpm_save_receiving_entry" class="button button-primary" value="' . esc_attr__('Save Receiving','book-production-manager') . '" />';
    echo '</form>';
    echo '<script>jQuery(function($){\n$("#bpm-add-receipt").on("click",function(){\nvar $rows = $("#bpm_receipts_rows");\nvar i = $rows.children().length;\n$rows.append("<tr>"+\n'<td><input type=\"date\" name=\"bpm_receipts['+i+'][date]\" /></td>'+\n'<td><input type=\"number\" name=\"bpm_receipts['+i+'][qty]\" min=\"1\" style=\"width:80px;\" /></td>'+\n'<td><button type=\"button\" class=\"bpm-remove-receipt\">Remove</button></td>'+\n"</tr>");\n});\n$("#bpm_receipts_rows").on("click",".bpm-remove-receipt",function(){$(this).closest('tr').remove();});\n});</script>';
    echo '</div>';
}
