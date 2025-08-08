<?php
/**
 * Billing/Payment Model/Service
 * Handles CRUD for vendor payments (custom table)
 *
 * @package BookProductionManager
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class BPM_Billing {
    /**
     * Get payments for a vendor
     * @param int $vendor_id
     * @return array
     */
    public static function get_payments($vendor_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'bpm_payments';
        return $wpdb->get_results($wpdb->prepare("SELECT * FROM $table WHERE vendor_id = %d ORDER BY payment_date DESC", $vendor_id), ARRAY_A);
    }

    /**
     * Add a payment
     * @param int $vendor_id
     * @param float $amount
     * @param string $date (Y-m-d)
     * @param string $notes
     * @param int|null $billing_id
     * @return int|false
     */
    public static function add_payment($vendor_id, $amount, $date, $notes = '', $billing_id = null) {
        global $wpdb;
        $table = $wpdb->prefix . 'bpm_payments';
        $wpdb->insert($table, array(
            'vendor_id' => intval($vendor_id),
            'amount' => floatval($amount),
            'payment_date' => sanitize_text_field($date),
            'notes' => sanitize_text_field($notes),
            'billing_id' => $billing_id ? intval($billing_id) : null,
        ));
        return $wpdb->insert_id;
    }

    /**
     * Delete a payment
     * @param int $payment_id
     * @return void
     */
    public static function delete_payment($payment_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'bpm_payments';
        $wpdb->delete($table, array('id'=>$payment_id));
    }
}
