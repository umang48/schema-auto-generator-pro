<?php
namespace SAGP\Core\Detectors;

class RecipeDetector extends BaseDetector {
    protected $schema_type = 'Recipe';
    protected $keywords = ['recipe', 'ingredients', 'cooking', 'bake', 'cook', 'preparation', 'serves', 'servings', 'minutes', 'hours', 'cup', 'tablespoon', 'teaspoon', 'oven'];
    
    public function detect($content, $post) {
        $confidence = $this->calculate_confidence($content);
        
        // Check for measurement units
        if (preg_match_all('/\b\d+\s*(cup|tbsp|tsp|oz|lb|gram|ml|liter)s?\b/i', $content) >= 3) {
            $confidence += 25;
        }
        
        if ($confidence < 40) {
            return null;
        }
        
        $schema = $this->get_base_schema($post);
        $schema['name'] = get_the_title($post->ID);
        $schema['description'] = get_the_excerpt($post->ID);
        
        // Extract cooking time
        if (preg_match('/(\d+)\s*(minute|min|hour|hr)s?/i', $content, $matches)) {
            $time = $matches[1];
            $unit = strtolower($matches[2]);
            
            if (strpos($unit, 'hour') !== false || strpos($unit, 'hr') !== false) {
                $schema['totalTime'] = 'PT' . $time . 'H';
            } else {
                $schema['totalTime'] = 'PT' . $time . 'M';
            }
        }
        
        // Image
        if (has_post_thumbnail($post->ID)) {
            $image_id = get_post_thumbnail_id($post->ID);
            $image_url = wp_get_attachment_image_url($image_id, 'full');
            $schema['image'] = $image_url;
        }
        
        // Author
        $author_id = $post->post_author;
        $schema['author'] = [
            '@type' => 'Person',
            'name' => get_the_author_meta('display_name', $author_id),
        ];
        
        return [
            'confidence' => $confidence,
            'schema' => $schema,
        ];
    }
}
