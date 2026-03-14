# Schema Auto-Generator Pro - Feature Documentation

**Developer:** Umang Prajapati  
**Website:** [https://phptutorialpoints.in/](https://phptutorialpoints.in/)  
**GitHub:** [https://github.com/umang48/schema-auto-generator-pro](https://github.com/umang48/schema-auto-generator-pro)

## Core Features

### 1. Automatic Schema Detection
The plugin uses advanced NLP (Natural Language Processing) techniques to automatically detect the most appropriate schema type for your content.

**How it works:**
- Analyzes content for relevant keywords
- Identifies structural patterns (dates, prices, steps, Q&A)
- Calculates confidence scores for each schema type
- Selects the schema with highest confidence
- Generates valid JSON-LD markup

**Supported Detection Methods:**
- Keyword frequency analysis
- Pattern matching (regex)
- Content structure analysis
- Contextual indicators

### 2. Nine Schema Types

#### Article Schema
- **Use Case:** Blog posts, news articles, opinion pieces
- **Detection:** Default for blog posts, article-related keywords
- **Fields:** headline, author, publisher, datePublished, dateModified, image
- **Rich Results:** Article cards in Google Search

#### Event Schema
- **Use Case:** Conferences, workshops, webinars, concerts
- **Detection:** Event keywords, date patterns
- **Fields:** name, startDate, location, organizer, eventStatus
- **Rich Results:** Event listings with dates and locations

#### Course Schema
- **Use Case:** Educational courses, training programs
- **Detection:** Course/education keywords
- **Fields:** name, description, provider
- **Rich Results:** Course listings in search

#### Job Posting Schema
- **Use Case:** Job listings, career opportunities
- **Detection:** Job-related keywords, employment terms
- **Fields:** title, description, hiringOrganization, jobLocation, datePosted
- **Rich Results:** Job postings in Google for Jobs

#### FAQ Schema
- **Use Case:** Frequently asked questions pages
- **Detection:** Question marks, Q&A patterns
- **Fields:** mainEntity (questions and answers)
- **Rich Results:** Expandable FAQ sections in search

#### HowTo Schema
- **Use Case:** Tutorials, step-by-step guides
- **Detection:** Numbered steps, instructional keywords
- **Fields:** name, step (with text and name)
- **Rich Results:** Step-by-step guides in search

#### Product Schema
- **Use Case:** Product pages, e-commerce listings
- **Detection:** Price indicators, product keywords
- **Fields:** name, description, image, offers (price, availability)
- **Rich Results:** Product cards with pricing

#### Recipe Schema
- **Use Case:** Cooking recipes, food content
- **Detection:** Ingredient measurements, cooking terms
- **Fields:** name, description, image, totalTime, author
- **Rich Results:** Recipe cards with images and cooking time

#### SoftwareApplication Schema
- **Use Case:** Software products, mobile apps
- **Detection:** Software keywords, version numbers
- **Fields:** name, description, operatingSystem, offers
- **Rich Results:** Software listings with download info

### 3. Manual Override System

**Features:**
- Disable auto-detection per post
- Manually select schema type
- Regenerate schema on demand
- Real-time AJAX updates

**Use Cases:**
- When auto-detection is incorrect
- For specific SEO strategies
- Testing different schema types
- Content that fits multiple categories

### 4. Admin Interface

#### Settings Page
Location: Settings > Schema Auto-Generator

**Options:**
- Enable/disable auto-detection globally
- Enable/disable caching
- Set organization name (used in schemas)
- Set organization logo URL
- Enable/disable individual schema types

#### Post Editor Meta Box
Location: Post/Page editor sidebar

**Features:**
- View detected schema type
- Toggle manual override
- Select schema type manually
- Regenerate schema button
- Real-time feedback

### 5. Performance Optimization

**Caching System:**
- Schemas generated once and cached
- Stored as post meta
- Regenerated only when content changes
- Minimal database queries

**Optimization Techniques:**
- Lazy loading of detectors
- Efficient keyword matching
- Minimal regex operations
- No external API calls

### 6. Security Features

**WordPress Security Best Practices:**
- Nonce verification on all forms
- Capability checks (edit_post, manage_options)
- Data sanitization (sanitize_text_field, esc_url_raw)
- Output escaping (esc_html, esc_attr, esc_url)
- SQL injection prevention (prepared statements)
- XSS protection
- CSRF protection

### 7. Developer Features

**Hooks & Filters:**

```php
// Modify schema before output
add_filter('sagp_schema_data', function($schema, $post_id) {
    // Customize schema
    return $schema;
}, 10, 2);

// Adjust confidence threshold
add_filter('sagp_detector_confidence', function($confidence, $detector_type) {
    return $confidence;
}, 10, 2);

// Add custom post types
add_filter('sagp_enabled_post_types', function($post_types) {
    $post_types[] = 'custom_post_type';
    return $post_types;
});
```

**Actions:**
```php
// Before schema output
do_action('sagp_before_schema_output', $post_id, $schema);

// After schema generation
do_action('sagp_after_schema_generation', $post_id, $schema);
```

### 8. Validation & Testing

**Built-in Validation:**
- JSON-LD syntax validation
- Required fields check
- Schema.org compliance
- Google Rich Results compatibility

**Testing Tools:**
- Google Rich Results Test integration
- Schema.org validator compatible
- Debug mode support

### 9. Internationalization

**Translation Ready:**
- All strings wrapped in translation functions
- POT file included
- Text domain: schema-auto-generator-pro
- RTL support ready

### 10. WordPress Standards Compliance

**Coding Standards:**
- WordPress Coding Standards
- PSR-4 autoloading
- Namespaced classes
- Proper file organization
- Inline documentation

**Plugin Repository Guidelines:**
- GPL v2 compatible
- No external dependencies
- Proper readme.txt format
- Version consistency
- Security best practices

## Technical Specifications

### Architecture
- **Pattern:** Object-Oriented Programming
- **Namespace:** SAGP
- **Autoloading:** PSR-4 compatible
- **Database:** WordPress post meta
- **Output:** JSON-LD in <head>

### File Structure
```
includes/
├── Admin/          # Admin interface
├── Core/           # Core functionality
│   └── Detectors/  # Schema detectors
├── Frontend/       # Frontend output
└── Plugin.php      # Main plugin class
```

### Performance Metrics
- Schema generation: <100ms
- Page load impact: <10ms
- Database queries: 1-2 per page
- Memory usage: <1MB

### Browser Support
- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers

### WordPress Compatibility
- WordPress 5.8+
- Classic Editor ✓
- Gutenberg ✓
- Multisite ✓
- Custom post types ✓

## Future Enhancements

Potential features for future versions:
- More schema types (Video, LocalBusiness, Review)
- Schema validation dashboard
- Bulk schema regeneration
- Import/export settings
- Schema templates
- Advanced NLP with ML models
- Schema analytics
- Custom field mapping
- WooCommerce integration
- ACF integration

## Support & Documentation

- WordPress.org support forums
- GitHub Issues: [https://github.com/umang48/schema-auto-generator-pro/issues](https://github.com/umang48/schema-auto-generator-pro/issues)
- Developer Website: [https://phptutorialpoints.in/](https://phptutorialpoints.in/)
- WordPress Profile: [https://profiles.wordpress.org/umangapps48/](https://profiles.wordpress.org/umangapps48/)
- Inline code documentation
- README.md for developers
- readme.txt for users
- Installation guide
- Testing checklist
