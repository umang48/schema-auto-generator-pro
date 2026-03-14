<?php
namespace SAGP\Core;

class SchemaGenerator {
    private $detectors = [];
    
    public function __construct() {
        $this->init_detectors();
        add_action('save_post', [$this, 'generate_schema_on_save'], 10, 2);
    }
    
    private function init_detectors() {
        $this->detectors = [
            new Detectors\ArticleDetector(),
            new Detectors\EventDetector(),
            new Detectors\CourseDetector(),
            new Detectors\JobPostingDetector(),
            new Detectors\FAQDetector(),
            new Detectors\HowToDetector(),
            new Detectors\ProductDetector(),
            new Detectors\RecipeDetector(),
            new Detectors\SoftwareDetector(),
        ];
    }
    
    public function generate_schema_on_save($post_id, $post) {
        // Skip autosave and revisions
        if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
            return;
        }
        
        // Check if auto-detect is enabled
        $settings = get_option('sagp_settings', []);
        if (empty($settings['auto_detect'])) {
            return;
        }
        
        // Generate schema
        $schema = $this->generate_schema($post);
        
        if ($schema) {
            update_post_meta($post_id, '_sagp_schema', $schema);
            update_post_meta($post_id, '_sagp_schema_type', $schema['@type']);
        }
    }
    
    public function generate_schema($post) {
        $content = $post->post_content . ' ' . $post->post_title;
        $content = wp_strip_all_tags($content);
        
        $detected_schema = null;
        $highest_confidence = 0;
        
        foreach ($this->detectors as $detector) {
            $result = $detector->detect($content, $post);
            
            if ($result && $result['confidence'] > $highest_confidence) {
                $highest_confidence = $result['confidence'];
                $detected_schema = $result['schema'];
            }
        }
        
        return $detected_schema;
    }
}
