# Quick Start Guide - Schema Auto-Generator Pro

**Developer:** Umang Prajapati | [https://phptutorialpoints.in/](https://phptutorialpoints.in/)  
**GitHub:** [https://github.com/umang48/schema-auto-generator-pro](https://github.com/umang48/schema-auto-generator-pro)

## 🚀 Get Started in 5 Minutes

### Step 1: Install the Plugin (1 minute)

**Option A: Via WordPress Admin**
1. Go to `Plugins > Add New > Upload Plugin`
2. Choose the ZIP file
3. Click `Install Now` then `Activate`

**Option B: Manual Installation**
1. Extract files to `/wp-content/plugins/schema-auto-generator-pro/`
2. Go to `Plugins` in WordPress admin
3. Click `Activate` on Schema Auto-Generator Pro

### Step 2: Configure Settings (2 minutes)

1. Go to `Settings > Schema Auto-Generator`
2. Check these settings:
   - ✅ Auto-Detect Schemas
   - ✅ Enable Caching
3. Enter your organization name
4. (Optional) Add organization logo URL
5. Click `Save Changes`

### Step 3: Test It Out (2 minutes)

**Create a Test Post:**

1. Go to `Posts > Add New`
2. Title: "How to Make Perfect Coffee"
3. Content:
```
Step 1: Boil water to 200°F
Step 2: Grind fresh coffee beans
Step 3: Pour water over grounds
Step 4: Wait 4 minutes
Step 5: Enjoy your perfect coffee!
```
4. Click `Publish`

**Verify Schema:**

1. View the post on frontend
2. Right-click > `View Page Source`
3. Search for `application/ld+json`
4. You should see HowTo schema!

### Step 4: Validate with Google

1. Copy your post URL
2. Go to: https://search.google.com/test/rich-results
3. Paste URL and click `Test URL`
4. See your schema validated! ✅

## 📝 Try Different Schema Types

### Article Schema
```
Title: "10 Tips for Better Productivity"
Content: Write a blog post with tips and advice
Result: Article schema with author and publisher
```

### Event Schema
```
Title: "Web Development Conference 2024"
Content: Join us on March 15, 2024 for our annual conference...
Result: Event schema with date and location
```

### Recipe Schema
```
Title: "Classic Chocolate Chip Cookies"
Content: 
Ingredients:
- 2 cups flour
- 1 cup sugar
- 1 cup chocolate chips

Bake for 12 minutes at 350°F
Result: Recipe schema with cooking time
```

### FAQ Schema
```
Title: "WordPress FAQ"
Content:
Q: What is WordPress?
A: WordPress is a content management system...

Q: Is WordPress free?
A: Yes, WordPress is open source and free...
Result: FAQ schema with questions and answers
```

### Product Schema
```
Title: "Premium WordPress Theme"
Content: Our theme costs $59 and includes...
Result: Product schema with pricing
```

## 🎯 Pro Tips

### Tip 1: Manual Override
If auto-detection picks wrong schema:
1. Find "Schema Auto-Generator" box in post editor
2. Check "Disable auto-detection"
3. Select correct schema type
4. Click "Regenerate Schema"

### Tip 2: Check Detection
After publishing, check the meta box to see:
- Detected schema type
- Confidence level
- Current status

### Tip 3: Optimize Content
Help the plugin detect better:
- Use clear keywords
- Structure content logically
- Include relevant details (dates, prices, steps)

### Tip 4: Test Everything
Before going live:
- Test each schema type
- Validate with Google Rich Results
- Check on mobile devices
- Verify in page source

## 🔧 Common Use Cases

### Blog Site
- Enable: Article, HowTo, FAQ
- Disable: Product, Recipe, Job Posting

### E-commerce Site
- Enable: Product, FAQ, HowTo
- Disable: Event, Course, Job Posting

### Educational Site
- Enable: Course, Article, HowTo, FAQ
- Disable: Product, Recipe, Job Posting

### Recipe Blog
- Enable: Recipe, Article, HowTo, FAQ
- Disable: Event, Course, Job Posting

### Job Board
- Enable: Job Posting, FAQ, Article
- Disable: Recipe, Product, Course

## 📊 Verify It's Working

### Method 1: View Source
1. Visit any post
2. Right-click > View Page Source
3. Search for: `application/ld+json`
4. See JSON-LD schema

### Method 2: Google Rich Results
1. Go to: https://search.google.com/test/rich-results
2. Enter post URL
3. Click "Test URL"
4. See detected schema types

### Method 3: Schema Validator
1. Copy JSON-LD from page source
2. Go to: https://validator.schema.org/
3. Paste JSON-LD
4. Check for errors

## ❓ Quick Troubleshooting

**Schema not appearing?**
- Check if auto-detection is enabled
- Verify post is published (not draft)
- Clear cache if using caching plugin

**Wrong schema type?**
- Use manual override in post editor
- Add more relevant keywords to content
- Select schema type manually

**Validation errors?**
- Check required fields are present
- Verify dates are in correct format
- Ensure URLs are valid

## 🎓 Learn More

- **Full Documentation:** See README.md
- **All Features:** See FEATURES.md
- **Installation Guide:** See INSTALLATION.md
- **Testing:** See TESTING-CHECKLIST.md

## 🆘 Need Help?

1. Check the FAQ in readme.txt
2. Visit WordPress.org support forums
3. GitHub Issues: [https://github.com/umang48/schema-auto-generator-pro/issues](https://github.com/umang48/schema-auto-generator-pro/issues)
4. Developer Website: [https://phptutorialpoints.in/](https://phptutorialpoints.in/)
5. Review documentation files

## ✅ You're Ready!

Your plugin is now:
- ✅ Installed and activated
- ✅ Configured with optimal settings
- ✅ Generating schemas automatically
- ✅ Validated with Google

**Start creating content and watch the schemas appear automatically!**

---

**Next Steps:**
1. Create more test posts
2. Try different schema types
3. Validate with Google
4. Monitor search console for rich results
5. Optimize content based on results

Happy schema generating! 🎉
