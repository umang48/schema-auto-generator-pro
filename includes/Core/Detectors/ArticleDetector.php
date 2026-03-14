<?php
namespace SAGP\Core\Detectors;

class ArticleDetector extends BaseDetector {
    protected $schema_type = 'Article';
    protected $keywords = ['article', 'blog', 'post', 'news', 'story', 'opinion'];
    
    public function detect($content, $post) {
        $confidence = $this->calculate_confidence($content);
        
        // Articles are default, so lower threshold
        if ($confidence < 10 && $post->post_type === 'post') {
            $confidence = 50; // Default for blog posts
        }
        
        if ($confidence < 30) {
            return null;
        }
        
        $schema = $this->get_base_schema($post);
        $schema['headline'] = get_the_title($post->ID);
        $schema['description'] = get_the_excerpt($post->ID);
        
        // Author
        $author_id = $post->post_author;
        $schema['author'] = [
            '@type' => 'Person',
            'name' => get_the_author_meta('display_name', $author_id),
            'url' => get_author_posts_url($author_id),
        ];
        
        // Publisher
        $settings = get_option('sagp_settings', []);
        $schema['publisher'] = [
            '@type' => 'Organization',
            'name' => $settings['organization_name'] ?? get_bloginfo('name'),
        ];
        
        if (!empty($settings['organization_logo'])) {
            $schema['publisher']['logo'] = [
                '@type' => 'ImageObject',
                'url' => $settings['organization_logo'],
            ];
        }
        
        // Featured image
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
