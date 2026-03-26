# 🚀 Quick Start Guide

Get your Performance Pro theme up and running in 5 minutes!

## Step 1: Install Theme (2 minutes)

### Upload to WordPress

1. Download `performance-pro-theme.zip`
2. Go to WordPress Admin → **Appearance** → **Themes** → **Add New**
3. Click **Upload Theme** → Choose file → **Install Now**
4. Click **Activate**

### Or Manual Install

```bash
# Navigate to WordPress themes directory
cd /path/to/wordpress/wp-content/themes/

# Extract theme
unzip performance-pro-theme.zip

# Or clone if using Git
git clone <repository-url> performance-pro-theme
```

## Step 2: Install ACF PRO (1 minute)

1. Purchase [ACF PRO](https://www.advancedcustomfields.com/pro/) if you haven't
2. Download the plugin
3. Go to **Plugins** → **Add New** → **Upload Plugin**
4. Install and activate
5. Enter your license key

## Step 3: Install Dependencies (1 minute)

Open terminal in theme directory:

```bash
cd wp-content/themes/performance-pro-theme
npm install
```

This installs:
- Vite
- Tailwind CSS
- PostCSS
- Autoprefixer
- And other build tools

## Step 4: Build Assets (30 seconds)

Build production-ready CSS and JavaScript:

```bash
npm run build
```

You should see:
```
✓ built in 2.3s
dist/app.css       15.2 kB │ gzip: 4.1 kB
dist/app.js        2.8 kB  │ gzip: 1.2 kB
```

## Step 5: Create Your First Block (30 seconds)

Generate a custom block:

```bash
npm run make:block hero
```

You'll see:
```
✓ Created directory: blocks/hero
✓ Created file: blocks/hero/block.json
✓ Created file: blocks/hero/render.php
✓ Created file: blocks/hero/index.css
✓ Created file: blocks/hero/index.js
✓ Created file: app/Fields/HeroFields.php

✓ Block created successfully!
```

## Step 6: Use Your Block (1 minute)

1. Go to **Pages** → **Add New**
2. Give it a title: "Home"
3. Click the **+** button
4. Search for "Hero"
5. Click **Hero Section** block
6. Fill in the fields:
   - **Title**: "Welcome to My Site"
   - **Description**: "This is built with Performance Pro"
   - **Button Text**: "Get Started"
   - **Button URL**: "#"
7. Click **Publish**
8. View your page!

## 🎉 You're Done!

Your theme is now:
- ✅ Installed and activated
- ✅ Built with optimized assets
- ✅ Ready for custom blocks
- ✅ Using Tailwind CSS
- ✅ ACF integrated

## What's Next?

### Create More Blocks

```bash
npm run make:block testimonials
npm run make:block pricing-table
npm run make:block contact-form
npm run make:block feature-grid
```

### Customize Styles

Edit `resources/css/app.css` and rebuild:

```bash
npm run build
```

### Development Mode

Enable hot module reloading:

```bash
npm run dev
```

Now changes to CSS/JS auto-reload in your browser!

### Customize Colors

Edit `tailwind.config.js`:

```javascript
theme: {
  extend: {
    colors: {
      primary: '#your-color',
    },
  },
},
```

## 📚 Need Help?

- Read the full [README.md](README.md)
- Check the [block examples](blocks/hero/)
- Review [Tailwind docs](https://tailwindcss.com/docs)
- Check [ACF docs](https://www.advancedcustomfields.com/resources/)

## 🐛 Common Issues

### Assets not loading?
```bash
npm run build
```

### Blocks not showing?
1. Make sure ACF PRO is activated
2. Refresh WordPress admin (Ctrl+R)

### Tailwind classes not working?
```bash
npm run build
```

### Want to start fresh?
```bash
rm -rf node_modules
npm install
npm run build
```

---

**Happy Building! 🚀**
