<?php
/*
Plugin Name: Book Production Manager
Description: Manage books, print orders, paper purchases, vendors, and billing for publishing workflows.
Version: 1.0.0
Author: Your Name
Text Domain: book-production-manager
*/

if ( ! defined( 'ABSPATH' ) ) exit;

class Book_Production_Manager {
    public function __construct() {
        add_action('admin_menu', array($this, 'register_admin_menu'));
        add_action('init', array($this, 'register_cpts'));
        // Placeholder for future hooks/actions
        do_action('bpm_init');
    }

    public function register_admin_menu() {
        add_menu_page(
            __('Book Production Manager', 'book-production-manager'),
            __('Book Production Manager', 'book-production-manager'),
            'manage_options',
            'bpm_dashboard',
            array($this, 'render_dashboard'),
            'dashicons-book',
            25
        );
        add_submenu_page('bpm_dashboard', __('Dashboard', 'book-production-manager'), __('Dashboard', 'book-production-manager'), 'manage_options', 'bpm_dashboard', array($this, 'render_dashboard'));
        add_submenu_page('bpm_dashboard', __('Books', 'book-production-manager'), __('Books', 'book-production-manager'), 'manage_options', 'edit.php?post_type=bpm_book');
        add_submenu_page('bpm_dashboard', __('Print Orders', 'book-production-manager'), __('Print Orders', 'book-production-manager'), 'manage_options', 'edit.php?post_type=bpm_print_order');
        add_submenu_page('bpm_dashboard', __('Book Receiving', 'book-production-manager'), __('Book Receiving', 'book-production-manager'), 'manage_options', 'bpm_book_receiving', 'bpm_render_book_receiving_admin');
        add_submenu_page('bpm_book_receiving', __('Book Receiving Entry', 'book-production-manager'), __('Book Receiving Entry', 'book-production-manager'), 'manage_options', 'bpm_book_receiving_entry', 'bpm_render_book_receiving_entry');
        add_submenu_page('bpm_dashboard', __('Paper Purchase', 'book-production-manager'), __('Paper Purchase', 'book-production-manager'), 'manage_options', 'edit.php?post_type=bpm_paper_purchase');
        add_submenu_page('bpm_dashboard', __('Vendors', 'book-production-manager'), __('Vendors', 'book-production-manager'), 'manage_options', 'edit.php?post_type=bpm_vendor');
        add_submenu_page('bpm_dashboard', __('Billing', 'book-production-manager'), __('Billing', 'book-production-manager'), 'manage_options', 'edit.php?post_type=bpm_billing');
        add_submenu_page('bpm_dashboard', __('Settings', 'book-production-manager'), __('Settings', 'book-production-manager'), 'manage_options', 'bpm_settings', array($this, 'render_settings'));
    }

    public function register_cpts() {
        // Books CPT
        register_post_type('bpm_book', array(
            'label' => __('Books', 'book-production-manager'),
            'public' => false,
            'show_ui' => true,
            'menu_icon' => 'dashicons-book',
            'supports' => array('title'),
            'show_in_menu' => false,
        ));
        // Print Orders CPT
        register_post_type('bpm_print_order', array(
            'label' => __('Print Orders', 'book-production-manager'),
            'public' => false,
            'show_ui' => true,
            'menu_icon' => 'dashicons-media-document',
            'supports' => array('title'),
            'show_in_menu' => false,
        ));
        // Paper Purchases CPT
        register_post_type('bpm_paper_purchase', array(
            'label' => __('Paper Purchases', 'book-production-manager'),
            'public' => false,
            'show_ui' => true,
            'menu_icon' => 'dashicons-media-spreadsheet',
            'supports' => array('title'),
            'show_in_menu' => false,
        ));
        // Vendors CPT
        register_post_type('bpm_vendor', array(
            'label' => __('Vendors', 'book-production-manager'),
            'public' => false,
            'show_ui' => true,
            'menu_icon' => 'dashicons-businessman',
            'supports' => array('title'),
            'show_in_menu' => false,
        ));
        // Billing CPT
        register_post_type('bpm_billing', array(
            'label' => __('Billing', 'book-production-manager'),
            'public' => false,
            'show_ui' => true,
            'menu_icon' => 'dashicons-money-alt',
            'supports' => array('title'),
            'show_in_menu' => false,
        ));
    }

    public function render_dashboard() {
        echo '<div class="wrap"><h1>' . esc_html__('Book Production Manager Dashboard', 'book-production-manager') . '</h1>';
        do_action('bpm_dashboard_content');
        echo '</div>';
    }

    public function render_settings() {
        if(function_exists('bpm_render_settings_page')) {
            bpm_render_settings_page();
        } else {
            echo '<div class="wrap"><h1>' . esc_html__('Book Production Manager Settings', 'book-production-manager') . '</h1><p>' . esc_html__('Settings page error: settings UI not found.', 'book-production-manager') . '</p></div>';
        }
    }
}

new Book_Production_Manager();

// Load meta box for Books CPT custom field
require_once plugin_dir_path(__FILE__) . 'includes/bpm-book-meta.php';
// Load dashboard and books admin logic
require_once plugin_dir_path(__FILE__) . 'includes/bpm-admin-dashboard.php';
// Load print order meta/admin logic
require_once plugin_dir_path(__FILE__) . 'includes/bpm-print-order-meta.php';
// Load autoloader for classes
require_once plugin_dir_path(__FILE__) . 'classes/autoload.php';
// Load vendor, billing, book receiving, reports, settings admin logic
require_once plugin_dir_path(__FILE__) . 'includes/bpm-vendor-meta.php';
require_once plugin_dir_path(__FILE__) . 'includes/bpm-billing-meta.php';
require_once plugin_dir_path(__FILE__) . 'includes/bpm-book-receiving.php';
require_once plugin_dir_path(__FILE__) . 'includes/bpm-reports.php';
require_once plugin_dir_path(__FILE__) . 'includes/bpm-settings.php';
require_once plugin_dir_path(__FILE__) . 'includes/bpm-book-receiving-admin.php';
require_once plugin_dir_path(__FILE__) . 'includes/bpm-book-receiving-entry.php';
// Load DB installer
require_once plugin_dir_path(__FILE__) . 'classes/class-bpm-db.php';

// Placeholder for custom hooks/actions
// do_action('bpm_loaded');
