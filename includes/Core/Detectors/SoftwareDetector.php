<?php
namespace SAGP\Core\Detectors;

class SoftwareDetector extends BaseDetector {
    protected $schema_type = 'SoftwareApplication';
    protected $keywords = ['software', 'app', 'application', 'download', 'install', 'version', 'platform', 'windows', 'mac', 'linux', 'android', 'ios', 'features', 'requirements'];
    
    public function detect($content, $post) {
        $confidence = $this->calculate_confidence($content);
        
        // Check for version numbers
        if (preg_match('/version\s+\d+\.\d+/i', $content)) {
            $confidence += 15;
        }
        
        if ($confidence < 35) {
            return null;
        }
        
        $schema = $this->get_base_schema($post);
        $schema['name'] = get_the_title($post->ID);
        $schema['description'] = get_the_excerpt($post->ID);
        
        // Operating system
        $os_keywords = ['windows', 'mac', 'linux', 'android', 'ios'];
        foreach ($os_keywords as $os) {
            if (stripos($content, $os) !== false) {
                $schema['operatingSystem'] = ucfirst($os);
                break;
            }
        }
        
        // Application category
        $schema['applicationCategory'] = 'SoftwareApplication';
        
        // Price
        $price = $this->extract_price($content);
        if ($price) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'price' => $price,
                'priceCurrency' => 'USD',
            ];
        } elseif (stripos($content, 'free') !== false) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ];
        }
        
        return [
            'confidence' => $confidence,
            'schema' => $schema,
        ];
    }
}
