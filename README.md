# Performance Pro WordPress Theme

A high-performance, modern WordPress theme built with **ACF PRO**, **Tailwind CSS**, and **Vite**. Features a powerful CLI tool for generating custom Gutenberg blocks automatically.

## 🚀 Features

- ⚡ **Lightning Fast** - Optimized for performance with minimal CSS/JS
- 🎨 **Tailwind CSS** - Utility-first CSS with proper purge configuration
- 📦 **Vite Build System** - Modern asset bundling with HMR support
- 🧱 **Modular Block Architecture** - Component-based development
- 🤖 **CLI Block Generator** - Create new blocks in seconds
- 🎯 **ACF PRO Integration** - Custom fields for Gutenberg blocks
- 🔧 **Zero Configuration** - Blocks auto-register, no manual setup needed
- 🎨 **Modern Design System** - Clean, responsive, accessible
- 📱 **Mobile First** - Responsive out of the box
- ♿ **Accessible** - WCAG compliant HTML structure

## 📋 Requirements

- **PHP**: 8.0 or higher
- **WordPress**: 6.0 or higher
- **ACF PRO**: Latest version
- **Node.js**: 18.0 or higher
- **npm**: 9.0 or higher

## 📦 Installation

### 1. Install the Theme

1. Download the theme ZIP file
2. Upload to WordPress via `Appearance > Themes > Add New > Upload Theme`
3. Or extract to `/wp-content/themes/performance-pro-theme/`
4. Activate the theme

### 2. Install ACF PRO

1. Purchase and download [ACF PRO](https://www.advancedcustomfields.com/pro/)
2. Install and activate the plugin
3. Enter your license key

### 3. Install Dependencies

Navigate to the theme directory and install npm packages:

```bash
cd wp-content/themes/performance-pro-theme
npm install
```

### 4. Build Assets

Build production-ready assets:

```bash
npm run build
```

## 🛠️ Development

### Available Commands

```bash
# Start Vite dev server with HMR
npm run dev

# Build production assets (minified)
npm run build

# Watch mode (rebuild on file changes)
npm run watch

# Preview production build
npm run preview

# Generate a new block
npm run make:block <block-name>
```

### Development Workflow

1. Start the dev server: `npm run dev`
2. Make changes to CSS/JS in `/resources`
3. Changes auto-reload in browser
4. Build for production: `npm run build`

## 🧱 Block System

### Creating a New Block

Use the CLI to generate a complete block structure:

```bash
npm run make:block hero
npm run make:block testimonial-slider
npm run make:block cta-section
```

This automatically creates:

```
blocks/hero/
├── block.json          # Block configuration
├── render.php          # PHP render template
├── index.css           # Block-specific styles
└── index.js            # Block-specific JavaScript

app/Fields/
└── HeroFields.php      # ACF field definitions
```

### Block Features

- ✅ **Auto-registration** - No manual registration needed
- ✅ **ACF integrated** - Field definitions included
- ✅ **Tailwind ready** - Pre-configured with utility classes
- ✅ **Server-side rendering** - PHP templates for performance
- ✅ **Preview support** - Works in Gutenberg editor
- ✅ **Alignment support** - Full, wide, and default widths

### Customizing a Block

After generating a block, customize it:

1. **Edit the template**: `blocks/hero/render.php`
2. **Configure ACF fields**: `app/Fields/HeroFields.php`
3. **Add custom styles**: `blocks/hero/index.css`
4. **Add JavaScript**: `blocks/hero/index.js`

Example render template:

```php
<?php
$title = get_field('title') ?: 'Default Title';
$text = get_field('text');
?>

<section class="<?php echo esc_attr($class); ?> py-20">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold mb-4">
            <?php echo esc_html($title); ?>
        </h2>
        <?php if ($text): ?>
            <p class="text-lg text-gray-600">
                <?php echo esc_html($text); ?>
            </p>
        <?php endif; ?>
    </div>
</section>
```

## 🎨 Styling

### Tailwind Configuration

Customize Tailwind in `tailwind.config.js`:

```javascript
module.exports = {
  theme: {
    extend: {
      colors: {
        primary: {
          // Your brand colors
        },
      },
    },
  },
};
```

### Adding Custom CSS

1. **Global styles**: Add to `resources/css/app.css`
2. **Block-specific styles**: Add to `blocks/{block-name}/index.css`

### Purge Configuration

Tailwind automatically purges unused CSS from:
- All PHP files in `/blocks`
- All JS/CSS files in `/resources`
- All PHP files in `/app`
- Root PHP files

Result: **Minimal CSS bundle** for production.

## 📁 Project Structure

```
performance-pro-theme/
├── app/                    # PHP classes (PSR-4 autoloaded)
│   ├── Core/
│   │   ├── Setup.php       # Theme setup
│   │   └── Enqueue.php     # Asset management
│   ├── Blocks/
│   │   └── RegisterBlocks.php  # Auto-register blocks
│   └── Fields/
│       └── HeroFields.php  # ACF field definitions
├── blocks/                 # Custom Gutenberg blocks
│   └── hero/
│       ├── block.json      # Block config
│       ├── render.php      # Template
│       ├── index.css       # Styles
│       └── index.js        # JavaScript
├── resources/              # Source assets
│   ├── css/
│   │   └── app.css         # Main styles (Tailwind)
│   └── js/
│       └── app.js          # Main JavaScript
├── dist/                   # Compiled assets (generated)
│   ├── app.css
│   ├── app.js
│   └── .vite/
│       └── manifest.json
├── scripts/
│   └── create-block.js     # CLI block generator
├── functions.php           # Theme bootstrap
├── style.css              # Theme info
├── header.php             # Header template
├── footer.php             # Footer template
├── index.php              # Main template
├── single.php             # Single post template
├── page.php               # Page template
├── vite.config.js         # Vite configuration
├── tailwind.config.js     # Tailwind configuration
├── postcss.config.js      # PostCSS configuration
└── package.json           # npm dependencies
```

## ⚡ Performance Features

### Optimization Techniques

- ✅ No jQuery dependency
- ✅ Deferred JavaScript loading
- ✅ Emoji scripts removed
- ✅ CSS purged (only used classes)
- ✅ Asset minification
- ✅ File-based cache busting (filemtime)
- ✅ Lazy loading enabled
- ✅ Minimal DOM manipulation
- ✅ Server-side rendering (PHP)

### Build Output

Production build generates:
- **app.css** - Minified, purged CSS (~10-50KB typically)
- **app.js** - Minified JavaScript
- **manifest.json** - For cache busting

## 🎯 Usage Guide

### 1. Create a Page

1. Go to `Pages > Add New`
2. Add a title
3. Click the `+` button to add blocks
4. Search for your custom blocks (e.g., "Hero Section")
5. Configure the block fields
6. Publish

### 2. Using the Hero Block

The theme includes a pre-built Hero block:

**Fields:**
- Title
- Subtitle
- Description
- Button Text
- Button URL
- Background Image
- Text Alignment
- Overlay Opacity

**Features:**
- Responsive design
- Background image support
- Adjustable overlay
- Alignment options (left, center, right)
- CTA button

### 3. Creating Custom Blocks

Generate a new block:

```bash
npm run make:block feature-grid
```

Then:
1. Edit `blocks/feature-grid/render.php` for layout
2. Edit `app/Fields/FeatureGridFields.php` for ACF fields
3. Refresh WordPress admin
4. Use the block in the editor

## 🔧 Advanced Configuration

### Custom Post Types

Add custom post types in `functions.php`:

```php
add_action('init', function() {
    register_post_type('portfolio', [
        'public' => true,
        'label' => 'Portfolio',
        'supports' => ['title', 'editor', 'thumbnail'],
    ]);
});
```

### Custom Taxonomies

Register taxonomies the same way:

```php
register_taxonomy('project_type', 'portfolio', [
    'label' => 'Project Types',
    'hierarchical' => true,
]);
```

### Widgets and Sidebars

Register sidebars in `app/Core/Setup.php`:

```php
register_sidebar([
    'name' => 'Sidebar',
    'id' => 'sidebar-1',
    'before_widget' => '<div class="widget">',
    'after_widget' => '</div>',
]);
```

## 🐛 Troubleshooting

### Assets Not Loading

1. Check if `dist/` folder exists: `npm run build`
2. Check file permissions
3. Clear WordPress cache
4. Check browser console for errors

### Blocks Not Appearing

1. Verify ACF PRO is installed and activated
2. Check `blocks/` folder structure
3. Refresh WordPress admin
4. Check browser console for JavaScript errors

### Tailwind Classes Not Working

1. Rebuild assets: `npm run build`
2. Check `tailwind.config.js` content paths
3. Verify class names are in scanned files
4. Check for typos in class names

### HMR Not Working

1. Check Vite dev server is running: `npm run dev`
2. Verify port 5173 is not blocked
3. Check `vite.config.js` server settings
4. Clear browser cache

## 📚 Documentation Links

- [ACF PRO Documentation](https://www.advancedcustomfields.com/resources/)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Vite Documentation](https://vitejs.dev/guide/)
- [WordPress Theme Development](https://developer.wordpress.org/themes/)

## 🤝 Contributing

This is a starter theme. Feel free to:
- Fork and customize for your projects
- Add your own blocks
- Extend functionality
- Share improvements

## 📄 License

GPL v2 or later

## 🙏 Credits

Built with:
- WordPress
- ACF PRO
- Tailwind CSS
- Vite
- PostCSS
- Autoprefixer

---

**Made with ❤️ for high-performance WordPress development**
