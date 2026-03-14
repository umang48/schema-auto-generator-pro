<?php
namespace SAGP;

class Activator {
    public static function activate() {
        // Set default options
        $default_options = [
            'enabled_schemas' => [
                'article' => true,
                'event' => true,
                'course' => true,
                'job_posting' => true,
                'faq' => true,
                'howto' => true,
                'product' => true,
                'recipe' => true,
                'software' => true,
            ],
            'auto_detect' => true,
            'cache_enabled' => true,
            'organization_name' => get_bloginfo('name'),
            'organization_logo' => '',
        ];
        
        add_option('sagp_settings', $default_options);
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}
