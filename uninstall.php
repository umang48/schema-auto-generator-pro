<?php
/**
 * Uninstall Script
 * Fired when the plugin is uninstalled
 */

// Exit if accessed directly
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete plugin options
delete_option('sagp_settings');

// Delete all post meta
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '_sagp_%'");

// Clear any cached data
delete_transient('sagp_schema_cache');

// Flush rewrite rules
flush_rewrite_rules();
