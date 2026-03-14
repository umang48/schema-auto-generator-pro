<?php
/**
 * Plugin Name: Schema Auto-Generator Pro
 * Plugin URI: https://github.com/umang48/schema-auto-generator-pro
 * Description: Automatically scan WordPress content and generate structured data schemas (JSON-LD) using AI/NLP techniques. Supports Event, Course, Job Posting, FAQ, HowTo, Product, Article, Recipe, and SoftwareApplication schemas.
 * Version: 1.0.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: Umang Prajapati
 * Author URI: https://phptutorialpoints.in/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: schema-auto-generator-pro
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('SAGP_VERSION', '1.0.0');
define('SAGP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SAGP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SAGP_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'SAGP\\';
    $base_dir = SAGP_PLUGIN_DIR . 'includes/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Initialize the plugin
function sagp_init() {
    // Load text domain
    load_plugin_textdomain('schema-auto-generator-pro', false, dirname(SAGP_PLUGIN_BASENAME) . '/languages');
    
    // Initialize main plugin class
    $plugin = SAGP\Plugin::get_instance();
    $plugin->init();
}
add_action('plugins_loaded', 'sagp_init');

// Activation hook
register_activation_hook(__FILE__, function() {
    require_once SAGP_PLUGIN_DIR . 'includes/Activator.php';
    SAGP\Activator::activate();
});

// Deactivation hook
register_deactivation_hook(__FILE__, function() {
    require_once SAGP_PLUGIN_DIR . 'includes/Deactivator.php';
    SAGP\Deactivator::deactivate();
});
