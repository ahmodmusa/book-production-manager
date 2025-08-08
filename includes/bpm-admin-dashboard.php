<?php
// Dashboard Stats and Books List Table Logic
if ( ! defined( 'ABSPATH' ) ) exit;

// Dashboard content rendering
add_action('bpm_dashboard_content', function() {
    // Book count
    $books_count = wp_count_posts('bpm_book')->publish;
    // Print orders count
    $print_orders_count = wp_count_posts('bpm_print_order')->publish;
    // Print orders by status (meta: _bpm_print_order_status)
    $statuses = array('processing' => 0, 'pending' => 0, 'completed' => 0);
    $args = array('post_type'=>'bpm_print_order','posts_per_page'=>-1,'post_status'=>'publish','fields'=>'ids');
    $orders = get_posts($args);
    foreach($orders as $oid) {
        $status = get_post_meta($oid, '_bpm_print_order_status', true);
        if(isset($statuses[$status])) $statuses[$status]++;
    }
    // Vendor due amount (meta: _bpm_vendor_due)
    $vendors = get_posts(['post_type'=>'bpm_vendor','posts_per_page'=>-1,'post_status'=>'publish','fields'=>'ids']);
    $total_due = 0;
    foreach($vendors as $vid) {
        $due = get_post_meta($vid, '_bpm_vendor_due', true);
        $total_due += floatval($due);
    }
    // Recent 5 print orders
    $recent_orders = get_posts([
        'post_type'=>'bpm_print_order',
        'posts_per_page'=>5,
        'post_status'=>'publish',
        'orderby'=>'date',
        'order'=>'DESC',
    ]);
    ?>
    <div class="bpm-dashboard-cards" style="display:flex;gap:20px;margin-bottom:30px;flex-wrap:wrap;">
        <div class="card" style="background:#fff;padding:20px 30px;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.07);min-width:180px;">
            <h2 style="margin:0;font-size:2em;"><?php echo esc_html($books_count); ?></h2>
            <div><?php _e('Books','book-production-manager'); ?></div>
        </div>
        <div class="card" style="background:#fff;padding:20px 30px;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.07);min-width:180px;">
            <h2 style="margin:0;font-size:2em;"><?php echo esc_html($print_orders_count); ?></h2>
            <div><?php _e('Print Orders','book-production-manager'); ?></div>
        </div>
        <div class="card" style="background:#fff;padding:20px 30px;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.07);min-width:180px;">
            <h2 style="margin:0;font-size:1.5em;">Processing: <?php echo $statuses['processing']; ?><br>Pending: <?php echo $statuses['pending']; ?><br>Completed: <?php echo $statuses['completed']; ?></h2>
            <div><?php _e('Print Orders by Status','book-production-manager'); ?></div>
        </div>
        <div class="card" style="background:#fff;padding:20px 30px;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.07);min-width:180px;">
            <h2 style="margin:0;font-size:2em;"><?php echo number_format_i18n($total_due, 2); ?></h2>
            <div><?php _e('Vendor Due Amount','book-production-manager'); ?></div>
        </div>
    </div>
    <h2><?php _e('Recent Print Orders','book-production-manager'); ?></h2>
    <table class="wp-list-table widefat fixed striped">
        <thead><tr><th><?php _e('Book Name','book-production-manager'); ?></th><th><?php _e('Status','book-production-manager'); ?></th><th><?php _e('Date','book-production-manager'); ?></th></tr></thead>
        <tbody>
        <?php foreach($recent_orders as $order):
            $book_id = get_post_meta($order->ID, '_bpm_print_order_book_id', true);
            $book_title = $book_id ? get_the_title($book_id) : __('N/A','book-production-manager');
            $status = get_post_meta($order->ID, '_bpm_print_order_status', true);
            $date = get_the_date('', $order->ID);
        ?>
        <tr>
            <td><?php echo esc_html($book_title); ?></td>
            <td><?php echo esc_html(ucfirst($status)); ?></td>
            <td><?php echo esc_html($date); ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php
});

// Books List Table Customization
add_filter('manage_bpm_book_posts_columns', function($columns) {
    $columns['bpm_book_pages'] = __('Pages','book-production-manager');
    return $columns;
});
add_action('manage_bpm_book_posts_custom_column', function($column, $post_id) {
    if($column === 'bpm_book_pages') {
        echo esc_html(get_post_meta($post_id, '_bpm_book_pages', true));
    }
}, 10, 2);
