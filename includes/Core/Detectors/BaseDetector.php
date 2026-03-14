<?php
namespace SAGP\Core\Detectors;

abstract class BaseDetector {
    protected $keywords = [];
    protected $schema_type = '';
    
    abstract public function detect($content, $post);
    
    protected function calculate_confidence($content) {
        $content_lower = strtolower($content);
        $matches = 0;
        $total_keywords = count($this->keywords);
        
        if ($total_keywords === 0) {
            return 0;
        }
        
        foreach ($this->keywords as $keyword) {
            if (stripos($content_lower, strtolower($keyword)) !== false) {
                $matches++;
            }
        }
        
        return ($matches / $total_keywords) * 100;
    }
    
    protected function extract_date($content) {
        // Extract dates in various formats
        $patterns = [
            '/\b(\d{4})-(\d{2})-(\d{2})\b/',
            '/\b(\d{1,2})\/(\d{1,2})\/(\d{4})\b/',
            '/\b(January|February|March|April|May|June|July|August|September|October|November|December)\s+(\d{1,2}),?\s+(\d{4})\b/i',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $content, $matches)) {
                return $matches[0];
            }
        }
        
        return null;
    }
    
    protected function extract_price($content) {
        // Extract price patterns
        if (preg_match('/\$\s*(\d+(?:\.\d{2})?)/', $content, $matches)) {
            return $matches[1];
        }
        
        if (preg_match('/(\d+(?:\.\d{2})?)\s*(?:USD|dollars?)/i', $content, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
    
    protected function get_base_schema($post) {
        return [
            '@context' => 'https://schema.org',
            '@type' => $this->schema_type,
            'url' => get_permalink($post->ID),
            'datePublished' => get_the_date('c', $post->ID),
            'dateModified' => get_the_modified_date('c', $post->ID),
        ];
    }
}
