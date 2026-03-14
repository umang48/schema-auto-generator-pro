<?php
namespace SAGP\Core\Detectors;

class CourseDetector extends BaseDetector {
    protected $schema_type = 'Course';
    protected $keywords = ['course', 'training', 'class', 'lesson', 'tutorial', 'learn', 'education', 'curriculum', 'syllabus', 'instructor', 'enroll'];
    
    public function detect($content, $post) {
        $confidence = $this->calculate_confidence($content);
        
        if ($confidence < 30) {
            return null;
        }
        
        $schema = $this->get_base_schema($post);
        $schema['name'] = get_the_title($post->ID);
        $schema['description'] = get_the_excerpt($post->ID);
        
        // Provider
        $settings = get_option('sagp_settings', []);
        $schema['provider'] = [
            '@type' => 'Organization',
            'name' => $settings['organization_name'] ?? get_bloginfo('name'),
            'url' => home_url(),
        ];
        
        return [
            'confidence' => $confidence,
            'schema' => $schema,
        ];
    }
}
