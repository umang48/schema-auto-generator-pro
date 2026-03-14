<?php
namespace SAGP\Admin;

class MetaBox {
    public function __construct() {
        add_action('add_meta_boxes', [$this, 'add_meta_box']);
        add_action('save_post', [$this, 'save_meta_box'], 10, 2);
        add_action('wp_ajax_sagp_regenerate_schema', [$this, 'ajax_regenerate_schema']);
    }
    
    public function add_meta_box() {
        $post_types = ['post', 'page'];
        
        foreach ($post_types as $post_type) {
            add_meta_box(
                'sagp_schema_meta_box',
                __('Schema Auto-Generator', 'schema-auto-generator-pro'),
                [$this, 'render_meta_box'],
                $post_type,
                'side',
                'default'
            );
        }
    }
    
    public function render_meta_box($post) {
        wp_nonce_field('sagp_meta_box', 'sagp_meta_box_nonce');
        
        $schema_type = get_post_meta($post->ID, '_sagp_schema_type', true);
        $manual_override = get_post_meta($post->ID, '_sagp_manual_override', true);
        
        ?>
        <div class="sagp-meta-box">
            <p>
                <label>
                    <input type="checkbox" name="sagp_manual_override" value="1" <?php checked($manual_override); ?>>
                    <?php esc_html_e('Disable auto-detection', 'schema-auto-generator-pro'); ?>
                </label>
            </p>
            
            <p>
                <label for="sagp_schema_type"><?php esc_html_e('Schema Type:', 'schema-auto-generator-pro'); ?></label>
                <select name="sagp_schema_type" id="sagp_schema_type">
                    <option value=""><?php esc_html_e('Auto-detect', 'schema-auto-generator-pro'); ?></option>
                    <option value="Article" <?php selected($schema_type, 'Article'); ?>><?php esc_html_e('Article', 'schema-auto-generator-pro'); ?></option>
                    <option value="Event" <?php selected($schema_type, 'Event'); ?>><?php esc_html_e('Event', 'schema-auto-generator-pro'); ?></option>
                    <option value="Course" <?php selected($schema_type, 'Course'); ?>><?php esc_html_e('Course', 'schema-auto-generator-pro'); ?></option>
                    <option value="JobPosting" <?php selected($schema_type, 'JobPosting'); ?>><?php esc_html_e('Job Posting', 'schema-auto-generator-pro'); ?></option>
                    <option value="FAQPage" <?php selected($schema_type, 'FAQPage'); ?>><?php esc_html_e('FAQ', 'schema-auto-generator-pro'); ?></option>
                    <option value="HowTo" <?php selected($schema_type, 'HowTo'); ?>><?php esc_html_e('HowTo', 'schema-auto-generator-pro'); ?></option>
                    <option value="Product" <?php selected($schema_type, 'Product'); ?>><?php esc_html_e('Product', 'schema-auto-generator-pro'); ?></option>
                    <option value="Recipe" <?php selected($schema_type, 'Recipe'); ?>><?php esc_html_e('Recipe', 'schema-auto-generator-pro'); ?></option>
                    <option value="SoftwareApplication" <?php selected($schema_type, 'SoftwareApplication'); ?>><?php esc_html_e('Software', 'schema-auto-generator-pro'); ?></option>
                </select>
            </p>
            
            <p>
                <button type="button" class="button" id="sagp-regenerate-schema">
                    <?php esc_html_e('Regenerate Schema', 'schema-auto-generator-pro'); ?>
                </button>
            </p>
            
            <?php if ($schema_type): ?>
            <p class="sagp-detected-type">
                <strong><?php esc_html_e('Detected:', 'schema-auto-generator-pro'); ?></strong>
                <span><?php echo esc_html($schema_type); ?></span>
            </p>
            <?php endif; ?>
        </div>
        <?php
    }
    
    public function save_meta_box($post_id, $post) {
        // Verify nonce
        if (!isset($_POST['sagp_meta_box_nonce']) || !wp_verify_nonce($_POST['sagp_meta_box_nonce'], 'sagp_meta_box')) {
            return;
        }
        
        // Check autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Check permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // Save manual override
        $manual_override = !empty($_POST['sagp_manual_override']);
        update_post_meta($post_id, '_sagp_manual_override', $manual_override);
        
        // Save schema type if manually set
        if (!empty($_POST['sagp_schema_type'])) {
            update_post_meta($post_id, '_sagp_schema_type', sanitize_text_field($_POST['sagp_schema_type']));
        }
    }
    
    public function ajax_regenerate_schema() {
        check_ajax_referer('sagp_nonce', 'nonce');
        
        $post_id = intval($_POST['post_id'] ?? 0);
        
        if (!$post_id || !current_user_can('edit_post', $post_id)) {
            wp_send_json_error(['message' => __('Invalid post ID', 'schema-auto-generator-pro')]);
        }
        
        $post = get_post($post_id);
        $generator = new \SAGP\Core\SchemaGenerator();
        $schema = $generator->generate_schema($post);
        
        if ($schema) {
            update_post_meta($post_id, '_sagp_schema', $schema);
            update_post_meta($post_id, '_sagp_schema_type', $schema['@type']);
            
            wp_send_json_success([
                'message' => __('Schema regenerated successfully', 'schema-auto-generator-pro'),
                'schema_type' => $schema['@type'],
            ]);
        } else {
            wp_send_json_error(['message' => __('Could not generate schema', 'schema-auto-generator-pro')]);
        }
    }
}
