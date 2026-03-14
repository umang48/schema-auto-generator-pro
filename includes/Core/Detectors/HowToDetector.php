<?php
namespace SAGP\Core\Detectors;

class HowToDetector extends BaseDetector {
    protected $schema_type = 'HowTo';
    protected $keywords = ['how to', 'tutorial', 'guide', 'step', 'instructions', 'steps', 'method', 'procedure', 'first', 'then', 'next', 'finally'];
    
    public function detect($content, $post) {
        $confidence = $this->calculate_confidence($content);
        
        // Check for numbered steps
        if (preg_match_all('/\b(step\s+\d+|^\d+\.|^\d+\))/im', $content) >= 3) {
            $confidence += 25;
        }
        
        if ($confidence < 40) {
            return null;
        }
        
        $schema = $this->get_base_schema($post);
        $schema['name'] = get_the_title($post->ID);
        $schema['description'] = get_the_excerpt($post->ID);
        
        // Extract steps
        $steps = $this->extract_steps($content);
        if (!empty($steps)) {
            $schema['step'] = $steps;
        }
        
        return [
            'confidence' => $confidence,
            'schema' => $schema,
        ];
    }
    
    private function extract_steps($content) {
        $steps = [];
        
        // Try to find numbered steps
        if (preg_match_all('/(?:step\s+)?(\d+)[.:\)]\s*(.+?)(?=(?:step\s+)?\d+[.:\)]|$)/is', $content, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                if (!empty(trim($match[2]))) {
                    $steps[] = [
                        '@type' => 'HowToStep',
                        'name' => 'Step ' . $match[1],
                        'text' => trim(substr($match[2], 0, 200)),
                    ];
                }
            }
        }
        
        return $steps;
    }
}
