<?php
// Reports Page for Book Production Manager
if ( ! defined( 'ABSPATH' ) ) exit;

add_action('admin_menu', function() {
    add_submenu_page('bpm_dashboard', __('Reports','book-production-manager'), __('Reports','book-production-manager'), 'manage_options', 'bpm_reports', 'bpm_render_reports_page');
});

function bpm_render_reports_page() {
    // Filters
    $books = get_posts(['post_type'=>'bpm_book','numberposts'=>-1,'post_status'=>'publish']);
    $vendors = get_posts(['post_type'=>'bpm_vendor','numberposts'=>-1,'post_status'=>'publish']);
    $selected_book = isset($_GET['book']) ? intval($_GET['book']) : '';
    $selected_vendor = isset($_GET['vendor']) ? intval($_GET['vendor']) : '';
    $date_from = isset($_GET['date_from']) ? sanitize_text_field($_GET['date_from']) : '';
    $date_to = isset($_GET['date_to']) ? sanitize_text_field($_GET['date_to']) : '';
    ?>
    <div class="wrap">
    <h1><?php _e('Production Reports','book-production-manager'); ?></h1>
    <form method="get" style="margin-bottom:20px;">
        <input type="hidden" name="page" value="bpm_reports" />
        <label><?php _e('Book','book-production-manager'); ?> <select name="book"><option value="">All</option><?php foreach($books as $b) echo '<option value="'.$b->ID.'"'.selected($selected_book,$b->ID,false).'>'.esc_html($b->post_title).'</option>'; ?></select></label>
        <label><?php _e('Vendor','book-production-manager'); ?> <select name="vendor"><option value="">All</option><?php foreach($vendors as $v) echo '<option value="'.$v->ID.'"'.selected($selected_vendor,$v->ID,false).'>'.esc_html($v->post_title).'</option>'; ?></select></label>
        <label><?php _e('From','book-production-manager'); ?> <input type="date" name="date_from" value="<?php echo esc_attr($date_from); ?>" /></label>
        <label><?php _e('To','book-production-manager'); ?> <input type="date" name="date_to" value="<?php echo esc_attr($date_to); ?>" /></label>
        <button class="button button-primary" type="submit"><?php _e('Filter','book-production-manager'); ?></button>
        <button class="button" type="submit" name="bpm_export_csv" value="1"><?php _e('Export CSV','book-production-manager'); ?></button>
    </form>
    <?php
    // Query print orders
    $args = ['post_type'=>'bpm_print_order','posts_per_page'=>-1,'post_status'=>'publish'];
    if($selected_book) $args['meta_query'][] = ['key'=>'_bpm_print_order_book_id','value'=>$selected_book];
    if($selected_vendor) $args['meta_query'][] = ['key'=>'_bpm_print_order_stages','value'=>$selected_vendor,'compare'=>'LIKE'];
    if($date_from) $args['date_query'][] = ['after'=>$date_from];
    if($date_to) $args['date_query'][] = ['before'=>$date_to];
    $orders = get_posts($args);
    // Prepare report rows
    $report_rows = [];
    foreach($orders as $order) {
        $book_id = get_post_meta($order->ID, '_bpm_print_order_book_id', true);
        $book_title = $book_id ? get_the_title($book_id) : '';
        $vendor_due = 0;
        $stages = get_post_meta($order->ID, '_bpm_print_order_stages', true);
        if(is_array($stages)) {
            foreach($stages as $stage) {
                if(isset($stage['vendor'])) $vendor_due += floatval($stage['amount']);
            }
        }
        $qty = get_post_meta($order->ID, '_bpm_print_order_qty', true);
        $received = get_post_meta($order->ID, '_bpm_print_order_received_qty', true);
        $waste = get_post_meta($order->ID, '_bpm_print_order_waste', true);
        $report_rows[] = [
            'Book'=>$book_title,
            'Copies Sent'=>$qty,
            'Copies Received'=>$received,
            'Pending'=>max(0,intval($qty)-intval($received)),
            'Vendor Due'=>$vendor_due,
            'Waste'=>$waste,
        ];
    }
    // Paper stock status (demo: just show a placeholder)
    $paper_stock = 1000; // TODO: replace with real stock logic
    ?>
    <h2><?php _e('Production Summary','book-production-manager'); ?></h2>
    <table class="wp-list-table widefat fixed striped">
        <thead><tr><th><?php _e('Book'); ?></th><th><?php _e('Copies Sent'); ?></th><th><?php _e('Copies Received'); ?></th><th><?php _e('Pending'); ?></th><th><?php _e('Vendor Due'); ?></th><th><?php _e('Waste'); ?></th></tr></thead>
        <tbody>
        <?php foreach($report_rows as $row): ?>
            <tr>
                <td><?php echo esc_html($row['Book']); ?></td>
                <td><?php echo esc_html($row['Copies Sent']); ?></td>
                <td><?php echo esc_html($row['Copies Received']); ?></td>
                <td><?php echo esc_html($row['Pending']); ?></td>
                <td><?php echo number_format_i18n($row['Vendor Due'],2); ?></td>
                <td><?php echo esc_html($row['Waste']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <h2><?php _e('Paper Stock Status','book-production-manager'); ?></h2>
    <p><?php printf(__('Current stock: %d sheets','book-production-manager'), $paper_stock); ?></p>
    </div>
    <?php
    // CSV Export
    if(isset($_GET['bpm_export_csv']) && $_GET['bpm_export_csv']=='1') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename=production_report.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, array_keys($report_rows[0]));
        foreach($report_rows as $row) fputcsv($out, $row);
        fclose($out);
        exit;
    }
}
