<?php
namespace SAGP\Core\Detectors;

class FAQDetector extends BaseDetector {
    protected $schema_type = 'FAQPage';
    protected $keywords = ['faq', 'frequently asked', 'questions', 'q&a', 'question', 'answer', 'how to', 'what is', 'why', 'when'];
    
    public function detect($content, $post) {
        $confidence = $this->calculate_confidence($content);
        
        // Check for question marks
        $question_count = substr_count($content, '?');
        if ($question_count >= 3) {
            $confidence += 20;
        }
        
        if ($confidence < 40) {
            return null;
        }
        
        $schema = $this->get_base_schema($post);
        $schema['mainEntity'] = $this->extract_faq_items($content);
        
        if (empty($schema['mainEntity'])) {
            return null;
        }
        
        return [
            'confidence' => $confidence,
            'schema' => $schema,
        ];
    }
    
    private function extract_faq_items($content) {
        $items = [];
        
        // Split by common FAQ patterns
        $lines = explode("\n", $content);
        $current_question = null;
        $current_answer = '';
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            if (empty($line)) {
                continue;
            }
            
            // Check if line is a question
            if (preg_match('/^(Q:|Question:|FAQ:)?\s*(.+\?)\s*$/i', $line, $matches)) {
                // Save previous Q&A
                if ($current_question && $current_answer) {
                    $items[] = [
                        '@type' => 'Question',
                        'name' => $current_question,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => trim($current_answer),
                        ],
                    ];
                }
                
                $current_question = $matches[2] ?? $matches[0];
                $current_answer = '';
            } elseif ($current_question) {
                $current_answer .= ' ' . $line;
            }
        }
        
        // Save last Q&A
        if ($current_question && $current_answer) {
            $items[] = [
                '@type' => 'Question',
                'name' => $current_question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => trim($current_answer),
                ],
            ];
        }
        
        return $items;
    }
}
