<?php
/**
 * Print Order Model/Service
 * Handles CRUD for print orders, stages, receipts (custom tables)
 *
 * @package BookProductionManager
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class BPM_Print_Order {
    /**
     * Get print order stages for an order
     * @param int $order_id
     * @return array
     */
    public static function get_stages($order_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'bpm_print_order_stages';
        return $wpdb->get_results($wpdb->prepare("SELECT * FROM $table WHERE order_id = %d", $order_id), ARRAY_A);
    }

    /**
     * Add or update a stage row for a print order
     * @param int $order_id
     * @param array $stage_data (stage_name, vendor_id, amount, payment_status)
     * @param int|null $stage_id
     * @return int|false
     */
    public static function save_stage($order_id, $stage_data, $stage_id = null) {
        global $wpdb;
        $table = $wpdb->prefix . 'bpm_print_order_stages';
        $data = array(
            'order_id' => $order_id,
            'stage_name' => sanitize_text_field($stage_data['stage_name']),
            'vendor_id' => intval($stage_data['vendor_id']),
            'amount' => floatval($stage_data['amount']),
            'payment_status' => sanitize_text_field($stage_data['payment_status']),
        );
        if($stage_id) {
            $wpdb->update($table, $data, array('id'=>$stage_id));
            return $stage_id;
        } else {
            $wpdb->insert($table, $data);
            return $wpdb->insert_id;
        }
    }

    /**
     * Delete a stage row
     * @param int $stage_id
     * @return void
     */
    public static function delete_stage($stage_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'bpm_print_order_stages';
        $wpdb->delete($table, array('id'=>$stage_id));
    }

    /**
     * Get receipts for an order
     * @param int $order_id
     * @return array
     */
    public static function get_receipts($order_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'bpm_book_receipts';
        return $wpdb->get_results($wpdb->prepare("SELECT * FROM $table WHERE order_id = %d ORDER BY receipt_date ASC", $order_id), ARRAY_A);
    }

    /**
     * Add a receipt row
     * @param int $order_id
     * @param string $date (Y-m-d)
     * @param int $qty
     * @return int|false
     */
    public static function add_receipt($order_id, $date, $qty) {
        global $wpdb;
        $table = $wpdb->prefix . 'bpm_book_receipts';
        $wpdb->insert($table, array(
            'order_id' => $order_id,
            'receipt_date' => sanitize_text_field($date),
            'qty' => intval($qty),
        ));
        return $wpdb->insert_id;
    }

    /**
     * Delete a receipt row
     * @param int $receipt_id
     * @return void
     */
    public static function delete_receipt($receipt_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'bpm_book_receipts';
        $wpdb->delete($table, array('id'=>$receipt_id));
    }
}
