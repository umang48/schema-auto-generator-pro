# Testing Checklist - Schema Auto-Generator Pro

## Pre-Installation Tests

- [ ] PHP version check (7.4+)
- [ ] WordPress version check (5.8+)
- [ ] No syntax errors in PHP files
- [ ] All required files present

## Installation Tests

- [ ] Plugin activates without errors
- [ ] Default settings are created
- [ ] No PHP warnings or notices
- [ ] Admin menu appears under Settings

## Settings Page Tests

- [ ] Settings page loads correctly
- [ ] All options are visible
- [ ] Settings save successfully
- [ ] Settings persist after save
- [ ] Form validation works
- [ ] Nonce verification works

## Post Editor Tests

- [ ] Meta box appears in post editor
- [ ] Meta box appears in page editor
- [ ] Dropdown shows all schema types
- [ ] Checkbox for manual override works
- [ ] Regenerate button functions
- [ ] AJAX requests work properly
- [ ] Nonce verification works

## Schema Detection Tests

### Article Schema
- [ ] Detects blog posts correctly
- [ ] Includes headline, author, publisher
- [ ] Includes featured image if present
- [ ] Includes publish/modified dates

### Event Schema
- [ ] Detects event-related content
- [ ] Extracts event dates
- [ ] Includes location information
- [ ] Includes organizer details

### Course Schema
- [ ] Detects educational content
- [ ] Includes provider information
- [ ] Includes course description

### Job Posting Schema
- [ ] Detects job listings
- [ ] Includes hiring organization
- [ ] Includes job location
- [ ] Includes date posted

### FAQ Schema
- [ ] Detects FAQ content
- [ ] Extracts questions and answers
- [ ] Handles multiple Q&A pairs
- [ ] Validates mainEntity structure

### HowTo Schema
- [ ] Detects tutorial content
- [ ] Extracts numbered steps
- [ ] Includes step descriptions
- [ ] Validates step structure

### Product Schema
- [ ] Detects product content
- [ ] Extracts price information
- [ ] Includes product image
- [ ] Includes offers structure

### Recipe Schema
- [ ] Detects recipe content
- [ ] Extracts cooking time
- [ ] Includes recipe image
- [ ] Includes author information

### Software Schema
- [ ] Detects software content
- [ ] Identifies operating system
- [ ] Extracts pricing
- [ ] Includes application category

## Frontend Output Tests

- [ ] Schema appears in page source
- [ ] JSON-LD is valid JSON
- [ ] Schema is in <head> section
- [ ] No duplicate schemas
- [ ] Manual override prevents output
- [ ] Schema validates with Google

## Performance Tests

- [ ] Schema generation is fast (<1s)
- [ ] Caching works correctly
- [ ] No N+1 query issues
- [ ] Memory usage is reasonable
- [ ] No slowdown on large sites

## Security Tests

- [ ] Nonce verification on all forms
- [ ] Capability checks on admin pages
- [ ] Data sanitization works
- [ ] XSS prevention works
- [ ] SQL injection prevention works
- [ ] CSRF protection works

## Compatibility Tests

- [ ] Works with Classic Editor
- [ ] Works with Gutenberg
- [ ] Works with custom post types
- [ ] Compatible with Yoast SEO
- [ ] Compatible with Rank Math
- [ ] Compatible with caching plugins
- [ ] Works on multisite

## Validation Tests

- [ ] Google Rich Results Test passes
- [ ] Schema.org validator passes
- [ ] No console errors
- [ ] No PHP errors in debug mode

## Uninstall Tests

- [ ] Deactivation works correctly
- [ ] Uninstall removes all data
- [ ] No orphaned database entries
- [ ] No leftover files

## WordPress Repository Tests

- [ ] Follows WordPress Coding Standards
- [ ] readme.txt is properly formatted
- [ ] Plugin headers are correct
- [ ] License is GPL compatible
- [ ] No trademark violations
- [ ] No external dependencies
- [ ] Proper text domain usage
- [ ] Translation ready

## Browser Tests

- [ ] Chrome/Edge
- [ ] Firefox
- [ ] Safari
- [ ] Mobile browsers

## Edge Cases

- [ ] Empty content
- [ ] Very long content
- [ ] Special characters in content
- [ ] Multiple schema types in one post
- [ ] Posts without featured images
- [ ] Posts without excerpts
- [ ] Draft posts (should not output)
- [ ] Private posts

## Documentation Tests

- [ ] README.md is complete
- [ ] readme.txt follows WP format
- [ ] Installation guide is clear
- [ ] Code is well commented
- [ ] Inline documentation exists

## Final Checks

- [ ] Version numbers match everywhere
- [ ] All TODOs are resolved
- [ ] No debug code left
- [ ] No console.log statements
- [ ] Assets are minified (if applicable)
- [ ] Screenshots added (for WP repo)
- [ ] Banner/icon created (for WP repo)

## Test Commands

```bash
# Check PHP syntax
php -l schema-auto-generator-pro.php

# Check all PHP files
find . -name "*.php" -exec php -l {} \;

# WordPress Coding Standards (if PHPCS installed)
phpcs --standard=WordPress .

# Create plugin ZIP
zip -r schema-auto-generator-pro.zip . -x "*.git*" "node_modules/*" "*.DS_Store"
```

## Google Rich Results Test

1. Publish a test post
2. Go to: https://search.google.com/test/rich-results
3. Enter post URL
4. Verify schema is detected
5. Check for errors/warnings

## Schema.org Validator

1. Copy generated JSON-LD
2. Go to: https://validator.schema.org/
3. Paste JSON-LD
4. Verify no errors

## Notes

- Test on fresh WordPress installation
- Test with default theme (Twenty Twenty-Four)
- Test with popular themes
- Test with PHP 7.4, 8.0, 8.1, 8.2
- Test with WordPress 5.8, 6.0, 6.4
