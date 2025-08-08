<?php
// Book Receiving Admin Page Wrapper
if ( ! defined( 'ABSPATH' ) ) exit;
require_once __DIR__ . '/bpm-book-receiving.php';

function bpm_render_book_receiving_admin() {
    echo '<div class="wrap bpm-book-receiving-admin"><h1 style="margin-bottom:24px;">' . esc_html__('Book Receiving', 'book-production-manager') . '</h1>';
    // Filter by book
    $books = get_posts(['post_type'=>'bpm_book','posts_per_page'=>-1,'post_status'=>'publish']);
    $selected_book = isset($_GET['bpm_book_filter']) ? intval($_GET['bpm_book_filter']) : 0;
    echo '<form method="get" style="margin-bottom:18px;display:flex;align-items:center;gap:10px;">';
    echo '<input type="hidden" name="page" value="bpm_book_receiving" />';
    echo '<label for="bpm_book_filter"><b>' . esc_html__('Filter by Book:', 'book-production-manager') . '</b></label> ';
    echo '<select name="bpm_book_filter" id="bpm_book_filter">';
    echo '<option value="">'.esc_html__('All Books','book-production-manager').'</option>';
    foreach($books as $book) {
        echo '<option value="'.$book->ID.'"'.($selected_book==$book->ID?' selected':'').'>'.esc_html($book->post_title).'</option>';
    }
    echo '</select> ';
    echo '<button type="submit" class="button">'.esc_html__('Filter','book-production-manager').'</button>';
    echo '</form>';
    // List all print orders and their receipts in a table
    $order_args = [
        'post_type' => 'bpm_print_order',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
    ];
    if ($selected_book) {
        $order_args['meta_query'] = [
            [
                'key'=>'_bpm_print_order_book_id',
                'value'=>$selected_book,
                'compare'=>'='
            ]
        ];
    }
    $orders = get_posts($order_args);
    if (empty($orders)) {
        echo '<p>' . esc_html__('No print orders found.', 'book-production-manager') . '</p>';
        echo '</div>';
        return;
    }
    echo '<table class="wp-list-table widefat fixed striped bpm-table-pro"><thead><tr>';
    echo '<th>' . esc_html__('Print Order', 'book-production-manager') . '</th>';
    echo '<th>' . esc_html__('Book', 'book-production-manager') . '</th>';
    echo '<th>' . esc_html__('Received Qty', 'book-production-manager') . '</th>';
    echo '<th>' . esc_html__('Waste', 'book-production-manager') . '</th>';
    echo '<th>' . esc_html__('Actions', 'book-production-manager') . '</th>';
    echo '</tr></thead><tbody>';
    foreach ($orders as $order) {
        $book_id = get_post_meta($order->ID, '_bpm_print_order_book_id', true);
        $book_title = $book_id ? get_the_title($book_id) : __('N/A','book-production-manager');
        $received_qty = get_post_meta($order->ID, '_bpm_print_order_received_qty', true);
        $waste = get_post_meta($order->ID, '_bpm_print_order_waste', true);
        $entry_url = admin_url('admin.php?page=bpm_book_receiving_entry&order_id='.$order->ID);
        echo '<tr>';
        echo '<td><b>' . esc_html($order->post_title) . '</b></td>';
        echo '<td>' . esc_html($book_title) . '</td>';
        echo '<td><span class="bpm-badge bpm-badge-green">' . esc_html($received_qty) . '</span></td>';
        echo '<td><span class="bpm-badge bpm-badge-red">' . esc_html($waste) . '</span></td>';
        echo '<td>';
        echo '<a class="button" href="' . esc_url($entry_url) . '">' . esc_html__('Add Receiving', 'book-production-manager') . '</a> ';
        echo '<a class="button button-primary" href="' . esc_url($entry_url) . '">' . esc_html__('Edit Receiving', 'book-production-manager') . '</a>';
        echo '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
    echo '<style>.bpm-badge{display:inline-block;padding:2px 8px;border-radius:10px;font-size:13px;font-weight:600;}.bpm-badge-green{background:#e8fbe6;color:#217a00;}.bpm-badge-red{background:#fdeaea;color:#c00;}.bpm-table-pro td,.bpm-table-pro th{vertical-align:middle;}</style>';
    echo '</div>';
}
