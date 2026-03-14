<?php
namespace SAGP\Admin;

class Settings {
    public function __construct() {
        add_action('admin_menu', [$this, 'add_menu']);
        add_action('admin_init', [$this, 'register_settings']);
    }
    
    public function add_menu() {
        add_options_page(
            __('Schema Auto-Generator', 'schema-auto-generator-pro'),
            __('Schema Auto-Generator', 'schema-auto-generator-pro'),
            'manage_options',
            'schema-auto-generator',
            [$this, 'render_settings_page']
        );
    }
    
    public function register_settings() {
        register_setting('sagp_settings_group', 'sagp_settings', [
            'sanitize_callback' => [$this, 'sanitize_settings'],
        ]);
    }
    
    public function sanitize_settings($input) {
        $sanitized = [];
        
        $sanitized['auto_detect'] = !empty($input['auto_detect']);
        $sanitized['cache_enabled'] = !empty($input['cache_enabled']);
        $sanitized['organization_name'] = sanitize_text_field($input['organization_name'] ?? '');
        $sanitized['organization_logo'] = esc_url_raw($input['organization_logo'] ?? '');
        
        $sanitized['enabled_schemas'] = [];
        $schema_types = ['article', 'event', 'course', 'job_posting', 'faq', 'howto', 'product', 'recipe', 'software'];
        
        foreach ($schema_types as $type) {
            $sanitized['enabled_schemas'][$type] = !empty($input['enabled_schemas'][$type]);
        }
        
        return $sanitized;
    }
    
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        $settings = get_option('sagp_settings', []);
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <form method="post" action="options.php">
                <?php
                settings_fields('sagp_settings_group');
                ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php esc_html_e('Auto-Detect Schemas', 'schema-auto-generator-pro'); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="sagp_settings[auto_detect]" value="1" <?php checked(!empty($settings['auto_detect'])); ?>>
                                <?php esc_html_e('Automatically detect and generate schemas', 'schema-auto-generator-pro'); ?>
                            </label>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php esc_html_e('Enable Caching', 'schema-auto-generator-pro'); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="sagp_settings[cache_enabled]" value="1" <?php checked(!empty($settings['cache_enabled'])); ?>>
                                <?php esc_html_e('Cache generated schemas for better performance', 'schema-auto-generator-pro'); ?>
                            </label>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php esc_html_e('Organization Name', 'schema-auto-generator-pro'); ?></th>
                        <td>
                            <input type="text" name="sagp_settings[organization_name]" value="<?php echo esc_attr($settings['organization_name'] ?? get_bloginfo('name')); ?>" class="regular-text">
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><?php esc_html_e('Organization Logo URL', 'schema-auto-generator-pro'); ?></th>
                        <td>
                            <input type="url" name="sagp_settings[organization_logo]" value="<?php echo esc_url($settings['organization_logo'] ?? ''); ?>" class="regular-text">
                            <p class="description"><?php esc_html_e('Used for Article and other schemas', 'schema-auto-generator-pro'); ?></p>
                        </td>
                    </tr>
                </table>
                
                <h2><?php esc_html_e('Enabled Schema Types', 'schema-auto-generator-pro'); ?></h2>
                <table class="form-table">
                    <?php
                    $schema_types = [
                        'article' => __('Article', 'schema-auto-generator-pro'),
                        'event' => __('Event', 'schema-auto-generator-pro'),
                        'course' => __('Course', 'schema-auto-generator-pro'),
                        'job_posting' => __('Job Posting', 'schema-auto-generator-pro'),
                        'faq' => __('FAQ', 'schema-auto-generator-pro'),
                        'howto' => __('HowTo', 'schema-auto-generator-pro'),
                        'product' => __('Product', 'schema-auto-generator-pro'),
                        'recipe' => __('Recipe', 'schema-auto-generator-pro'),
                        'software' => __('Software Application', 'schema-auto-generator-pro'),
                    ];
                    
                    foreach ($schema_types as $key => $label) {
                        ?>
                        <tr>
                            <th scope="row"><?php echo esc_html($label); ?></th>
                            <td>
                                <label>
                                    <input type="checkbox" name="sagp_settings[enabled_schemas][<?php echo esc_attr($key); ?>]" value="1" <?php checked(!empty($settings['enabled_schemas'][$key])); ?>>
                                    <?php esc_html_e('Enable', 'schema-auto-generator-pro'); ?>
                                </label>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
                
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
