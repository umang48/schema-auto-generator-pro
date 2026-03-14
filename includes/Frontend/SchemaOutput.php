<?php
namespace SAGP\Frontend;

class SchemaOutput {
    public function __construct() {
        add_action('wp_head', [$this, 'output_schema'], 1);
    }
    
    public function output_schema() {
        if (!is_singular()) {
            return;
        }
        
        global $post;
        
        // Check if manual override is enabled
        $manual_override = get_post_meta($post->ID, '_sagp_manual_override', true);
        if ($manual_override) {
            return;
        }
        
        // Get cached schema
        $schema = get_post_meta($post->ID, '_sagp_schema', true);
        
        if (empty($schema)) {
            return;
        }
        
        // Validate schema
        if (!$this->validate_schema($schema)) {
            return;
        }
        
        // Output JSON-LD
        echo "\n<!-- Schema Auto-Generator Pro v" . esc_attr(SAGP_VERSION) . " -->\n";
        echo '<script type="application/ld+json">' . "\n";
        echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        echo "\n" . '</script>' . "\n";
        echo "<!-- /Schema Auto-Generator Pro -->\n\n";
    }
    
    private function validate_schema($schema) {
        // Basic validation
        if (!is_array($schema)) {
            return false;
        }
        
        if (empty($schema['@context']) || empty($schema['@type'])) {
            return false;
        }
        
        return true;
    }
}
