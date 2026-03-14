<?php
namespace SAGP;

class Deactivator {
    public static function deactivate() {
        // Clear cached schemas
        delete_transient('sagp_schema_cache');
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}
