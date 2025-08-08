<?php
/**
 * Book Production Manager DB Installer
 * Handles custom table creation and upgrades
 *
 * @package BookProductionManager
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class BPM_DB {
    /**
     * Install or upgrade all custom tables
     */
    public static function install() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        // Print Order Stages Table
        $table_stages = $wpdb->prefix . 'bpm_print_order_stages';
        $sql1 = "CREATE TABLE $table_stages (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            order_id BIGINT UNSIGNED NOT NULL,
            stage_name VARCHAR(100) NOT NULL,
            vendor_id BIGINT UNSIGNED,
            amount DECIMAL(12,2) NOT NULL DEFAULT 0,
            payment_status VARCHAR(20) NOT NULL,
            PRIMARY KEY (id),
            KEY order_id (order_id),
            KEY vendor_id (vendor_id)
        ) $charset_collate;";
        // Book Receipts Table
        $table_receipts = $wpdb->prefix . 'bpm_book_receipts';
        $sql2 = "CREATE TABLE $table_receipts (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            order_id BIGINT UNSIGNED NOT NULL,
            receipt_date DATE NOT NULL,
            qty INT UNSIGNED NOT NULL,
            PRIMARY KEY (id),
            KEY order_id (order_id)
        ) $charset_collate;";
        // Payments Table
        $table_payments = $wpdb->prefix . 'bpm_payments';
        $sql3 = "CREATE TABLE $table_payments (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            vendor_id BIGINT UNSIGNED NOT NULL,
            amount DECIMAL(12,2) NOT NULL,
            payment_date DATE NOT NULL,
            notes TEXT,
            billing_id BIGINT UNSIGNED,
            PRIMARY KEY (id),
            KEY vendor_id (vendor_id)
        ) $charset_collate;";
        dbDelta($sql1);
        dbDelta($sql2);
        dbDelta($sql3);
    }
}

// Hook install to plugin activation
register_activation_hook(
    dirname(dirname(__FILE__)) . '/book-production-manager.php',
    array('BPM_DB', 'install')
);
