<?php
namespace SAGP;

class Plugin {
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {}
    
    public function init() {
        // Initialize components
        new Admin\Settings();
        new Admin\MetaBox();
        new Frontend\SchemaOutput();
        new Core\SchemaGenerator();
        
        // Register assets
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
    }
    
    public function enqueue_admin_assets($hook) {
        if ('post.php' === $hook || 'post-new.php' === $hook || strpos($hook, 'schema-auto-generator') !== false) {
            wp_enqueue_style(
                'sagp-admin',
                SAGP_PLUGIN_URL . 'assets/css/admin.css',
                [],
                SAGP_VERSION
            );
            
            wp_enqueue_script(
                'sagp-admin',
                SAGP_PLUGIN_URL . 'assets/js/admin.js',
                ['jquery'],
                SAGP_VERSION,
                true
            );
            
            wp_localize_script('sagp-admin', 'sagpData', [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('sagp_nonce'),
            ]);
        }
    }
}
