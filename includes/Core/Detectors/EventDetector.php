<?php
namespace SAGP\Core\Detectors;

class EventDetector extends BaseDetector {
    protected $schema_type = 'Event';
    protected $keywords = ['event', 'conference', 'workshop', 'seminar', 'webinar', 'meetup', 'concert', 'festival', 'venue', 'registration', 'attend'];
    
    public function detect($content, $post) {
        $confidence = $this->calculate_confidence($content);
        
        if ($confidence < 30) {
            return null;
        }
        
        $schema = $this->get_base_schema($post);
        $schema['name'] = get_the_title($post->ID);
        $schema['description'] = get_the_excerpt($post->ID);
        
        // Try to extract event date
        $event_date = $this->extract_date($content);
        if ($event_date) {
            $schema['startDate'] = date('c', strtotime($event_date));
        }
        
        // Location
        $schema['location'] = [
            '@type' => 'Place',
            'name' => 'To be announced',
        ];
        
        // Organizer
        $settings = get_option('sagp_settings', []);
        $schema['organizer'] = [
            '@type' => 'Organization',
            'name' => $settings['organization_name'] ?? get_bloginfo('name'),
            'url' => home_url(),
        ];
        
        // Event status
        $schema['eventStatus'] = 'https://schema.org/EventScheduled';
        $schema['eventAttendanceMode'] = 'https://schema.org/OfflineEventAttendanceMode';
        
        return [
            'confidence' => $confidence,
            'schema' => $schema,
        ];
    }
}
