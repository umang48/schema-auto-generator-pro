<?php
namespace SAGP\Core\Detectors;

class JobPostingDetector extends BaseDetector {
    protected $schema_type = 'JobPosting';
    protected $keywords = ['job', 'hiring', 'position', 'career', 'employment', 'vacancy', 'apply', 'salary', 'full-time', 'part-time', 'remote', 'responsibilities', 'qualifications'];
    
    public function detect($content, $post) {
        $confidence = $this->calculate_confidence($content);
        
        if ($confidence < 30) {
            return null;
        }
        
        $schema = $this->get_base_schema($post);
        $schema['title'] = get_the_title($post->ID);
        $schema['description'] = get_the_excerpt($post->ID);
        
        // Hiring organization
        $settings = get_option('sagp_settings', []);
        $schema['hiringOrganization'] = [
            '@type' => 'Organization',
            'name' => $settings['organization_name'] ?? get_bloginfo('name'),
            'url' => home_url(),
        ];
        
        // Job location
        $schema['jobLocation'] = [
            '@type' => 'Place',
            'address' => [
                '@type' => 'PostalAddress',
                'addressCountry' => 'US',
            ],
        ];
        
        // Date posted
        $schema['datePosted'] = get_the_date('c', $post->ID);
        
        return [
            'confidence' => $confidence,
            'schema' => $schema,
        ];
    }
}
