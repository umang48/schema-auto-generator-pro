<?php
namespace SAGP\Core\Detectors;

class ProductDetector extends BaseDetector {
    protected $schema_type = 'Product';
    protected $keywords = ['product', 'price', 'buy', 'purchase', 'sale', 'discount', 'shipping', 'stock', 'available', 'brand', 'model', 'features', 'specifications'];
    
    public function detect($content, $post) {
        $confidence = $this->calculate_confidence($content);
        
        // Check for price indicators
        if (preg_match('/\$\d+|\d+\s*USD/i', $content)) {
            $confidence += 20;
        }
        
        if ($confidence < 35) {
            return null;
        }
        
        $schema = $this->get_base_schema($post);
        $schema['name'] = get_the_title($post->ID);
        $schema['description'] = get_the_excerpt($post->ID);
        
        // Extract price
        $price = $this->extract_price($content);
        if ($price) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'price' => $price,
                'priceCurrency' => 'USD',
                'availability' => 'https://schema.org/InStock',
                'url' => get_permalink($post->ID),
            ];
        }
        
        // Image
        if (has_post_thumbnail($post->ID)) {
            $image_id = get_post_thumbnail_id($post->ID);
            $image_url = wp_get_attachment_image_url($image_id, 'full');
            $schema['image'] = $image_url;
        }
        
        return [
            'confidence' => $confidence,
            'schema' => $schema,
        ];
    }
}
