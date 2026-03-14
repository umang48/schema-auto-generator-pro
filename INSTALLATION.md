# Installation Guide - Schema Auto-Generator Pro

**Developer:** Umang Prajapati  
**Website:** [https://phptutorialpoints.in/](https://phptutorialpoints.in/)  
**GitHub:** [https://github.com/umang48/schema-auto-generator-pro](https://github.com/umang48/schema-auto-generator-pro)

## Quick Start

### Method 1: WordPress Admin (Recommended)
1. Download the plugin as a ZIP file
2. Go to WordPress Admin > Plugins > Add New
3. Click "Upload Plugin"
4. Choose the ZIP file and click "Install Now"
5. Click "Activate Plugin"

### Method 2: Manual Installation
1. Extract the plugin files
2. Upload the `schema-auto-generator-pro` folder to `/wp-content/plugins/`
3. Go to WordPress Admin > Plugins
4. Find "Schema Auto-Generator Pro" and click "Activate"

## Configuration

### Initial Setup
1. Go to Settings > Schema Auto-Generator
2. Configure basic settings:
   - Enable Auto-Detect Schemas (recommended)
   - Enable Caching (recommended)
   - Set your Organization Name
   - Add Organization Logo URL (optional)

3. Select which schema types to enable:
   - Article ✓
   - Event ✓
   - Course ✓
   - Job Posting ✓
   - FAQ ✓
   - HowTo ✓
   - Product ✓
   - Recipe ✓
   - Software Application ✓

4. Click "Save Changes"

### Using the Plugin

#### Automatic Mode (Default)
1. Create or edit a post/page
2. Write your content normally
3. Save/publish the post
4. The plugin automatically detects and generates the appropriate schema
5. View your page source to see the JSON-LD schema in the `<head>` section

#### Manual Override
1. In the post editor, find the "Schema Auto-Generator" meta box (right sidebar)
2. Check "Disable auto-detection" if you want manual control
3. Select the schema type from the dropdown
4. Click "Regenerate Schema" to generate with your selected type
5. Save the post

## Verification

### Check if Schema is Working
1. Publish a post
2. View the post on the frontend
3. Right-click and select "View Page Source"
4. Search for `application/ld+json`
5. You should see the generated schema

### Test with Google Rich Results
1. Go to https://search.google.com/test/rich-results
2. Enter your post URL
3. Click "Test URL"
4. Google will validate your schema markup

## Troubleshooting

### Schema Not Appearing
- Check if auto-detection is enabled in Settings
- Verify the post is published (not draft)
- Check if manual override is disabled
- Clear any caching plugins

### Wrong Schema Type Detected
- Use manual override in the post editor
- Select the correct schema type
- Click "Regenerate Schema"

### Performance Issues
- Enable caching in plugin settings
- Use a caching plugin (WP Super Cache, W3 Total Cache)
- Optimize your database

## Requirements Check

Before installation, ensure:
- ✓ WordPress 5.8 or higher
- ✓ PHP 7.4 or higher
- ✓ Write permissions on wp-content/plugins/

## Uninstallation

If you need to remove the plugin:
1. Deactivate the plugin
2. Delete the plugin
3. All plugin data will be automatically removed (settings, post meta)

## Support

For issues or questions:
- Check the FAQ in readme.txt
- Visit WordPress.org support forums
- GitHub Issues: [https://github.com/umang48/schema-auto-generator-pro/issues](https://github.com/umang48/schema-auto-generator-pro/issues)
- Developer Website: [https://phptutorialpoints.in/](https://phptutorialpoints.in/)
- WordPress Profile: [https://profiles.wordpress.org/umangapps48/](https://profiles.wordpress.org/umangapps48/)

## Next Steps

After installation:
1. Test with a few posts to see auto-detection in action
2. Use Google Rich Results Test to validate
3. Monitor your search console for rich results
4. Adjust settings based on your content types
