# 🧪 Testing Instructions

This guide will walk you through testing all features of the Performance Pro theme.

## Prerequisites Checklist

Before testing, ensure you have:

- [ ] WordPress 6.0+ installed
- [ ] PHP 8.0+ running
- [ ] ACF PRO plugin installed and activated
- [ ] Node.js 18+ and npm 9+ installed
- [ ] Theme uploaded to `/wp-content/themes/`

## Step-by-Step Testing

### 1. Theme Installation Test

**Objective**: Verify theme installs correctly

```bash
# Navigate to theme directory
cd /path/to/wordpress/wp-content/themes/performance-pro-theme

# Check directory structure
ls -la

# You should see:
# - app/
# - blocks/
# - resources/
# - scripts/
# - functions.php
# - style.css
# - package.json
# - vite.config.js
# - tailwind.config.js
```

**WordPress Admin**:
1. Go to **Appearance** → **Themes**
2. Verify "Performance Pro Theme" appears
3. Click **Activate**
4. Check for any PHP errors
5. Visit frontend - should display default WordPress content

✅ **Pass**: Theme activates without errors  
❌ **Fail**: Check PHP error logs

---

### 2. Dependency Installation Test

**Objective**: Verify npm packages install correctly

```bash
npm install
```

**Expected Output**:
```
added 245 packages in 23s
```

**Verify**:
```bash
# Check node_modules exists
ls node_modules/

# Verify key packages
npm list vite tailwindcss postcss autoprefixer
```

✅ **Pass**: All packages install without errors  
❌ **Fail**: Run `npm cache clean --force` and retry

---

### 3. Build System Test

**Objective**: Verify Vite builds assets correctly

```bash
npm run build
```

**Expected Output**:
```
vite v5.0.0 building for production...
✓ 45 modules transformed.
dist/app.css       15.2 kB │ gzip: 4.1 kB
dist/app.js        2.8 kB  │ gzip: 1.2 kB
✓ built in 2.34s
```

**Verify**:
```bash
# Check dist folder
ls -lh dist/

# Should contain:
# - app.css
# - app.js
# - .vite/manifest.json
```

**Frontend Test**:
1. Reload any WordPress page
2. Open browser DevTools → Network tab
3. Verify `app.css` and `app.js` load from `/dist/`
4. Check file sizes match build output

✅ **Pass**: Assets compile and load correctly  
❌ **Fail**: Check console for errors

---

### 4. Block Generator Test

**Objective**: Verify CLI creates blocks correctly

```bash
npm run make:block test-block
```

**Expected Output**:
```
Creating block: Test Block
Slug: test-block

✓ Created directory: blocks/test-block
✓ Created file: blocks/test-block/block.json
✓ Created file: blocks/test-block/render.php
✓ Created file: blocks/test-block/index.css
✓ Created file: blocks/test-block/index.js
✓ Created file: app/Fields/TestBlockFields.php

✓ Block created successfully!
```

**Verify Files**:
```bash
# Check block directory
ls blocks/test-block/

# Should contain:
# - block.json
# - render.php
# - index.css
# - index.js

# Check fields file
cat app/Fields/TestBlockFields.php
```

**Verify Content**:
```bash
# Check block.json has correct name
grep '"name"' blocks/test-block/block.json
# Should show: "name": "acf/test-block"

# Check render.php exists and has content
head -5 blocks/test-block/render.php
```

✅ **Pass**: All files created with correct structure  
❌ **Fail**: Check script permissions

---

### 5. Block Registration Test

**Objective**: Verify blocks auto-register in WordPress

1. **Refresh WordPress Admin**
   - Press Ctrl+R (Cmd+R on Mac)
   - Or clear browser cache

2. **Create/Edit a Page**
   - Go to **Pages** → **Add New**
   - Click the **+** block inserter button
   - Search for "test block"

3. **Verify Block Appears**
   - Should see "Test Block" in search results
   - Should have the icon you defined
   - Should show the description

✅ **Pass**: Block appears in block inserter  
❌ **Fail**: Check ACF PRO is activated

---

### 6. Hero Block Test

**Objective**: Test the included Hero block

1. **Create a New Page**
   - Go to **Pages** → **Add New**
   - Title: "Hero Test"

2. **Add Hero Block**
   - Click **+** → Search "hero"
   - Add **Hero Section** block

3. **Configure Fields**
   - **Title**: "Welcome to Performance Pro"
   - **Subtitle**: "Lightning Fast WordPress"
   - **Description**: "Built with ACF, Tailwind, and Vite"
   - **Button Text**: "Get Started"
   - **Button URL**: "#features"
   - **Text Alignment**: Center
   - **Overlay Opacity**: 50

4. **Publish and View**
   - Click **Publish**
   - Click **View Page**

**Verify Frontend**:
- [ ] Title displays correctly
- [ ] All text fields render
- [ ] Button appears and is clickable
- [ ] Styling looks good (Tailwind classes applied)
- [ ] Responsive on mobile (test by resizing window)
- [ ] No console errors

✅ **Pass**: Hero block works perfectly  
❌ **Fail**: Check browser console for errors

---

### 7. Tailwind CSS Test

**Objective**: Verify Tailwind classes work

1. **Edit Hero Block**
2. **Inspect Element** in browser
3. Verify classes like:
   - `text-4xl` → font-size: 2.25rem
   - `font-bold` → font-weight: 700
   - `mb-4` → margin-bottom: 1rem
   - `container` → max-width and padding

4. **Test Custom Classes**
   - Edit `resources/css/app.css`
   - Add: `.test-class { @apply text-red-500; }`
   - Run: `npm run build`
   - Use class in block
   - Verify it works

✅ **Pass**: Tailwind utility classes work  
❌ **Fail**: Rebuild assets: `npm run build`

---

### 8. Performance Test

**Objective**: Verify performance optimizations

**Check jQuery**:
```bash
# View page source
# Search for "jquery"
# Should NOT find jQuery loaded (unless specifically added)
```

**Check Asset Sizes**:
```bash
ls -lh dist/

# CSS should be < 50KB
# JS should be < 10KB
```

**Browser DevTools**:
1. Open DevTools → Network tab
2. Reload page
3. Check:
   - [ ] CSS loads once
   - [ ] JS loads with defer attribute
   - [ ] No emoji scripts
   - [ ] No jQuery migrate
   - [ ] Minimal requests

**Lighthouse Test**:
1. Open DevTools → Lighthouse tab
2. Run audit
3. Check scores:
   - Performance: 90+
   - Accessibility: 90+
   - Best Practices: 90+
   - SEO: 90+

✅ **Pass**: High performance scores  
❌ **Fail**: Check for blocking resources

---

### 9. Responsive Design Test

**Objective**: Verify mobile responsiveness

**Test Breakpoints**:
- [ ] Mobile (375px): Layout works
- [ ] Tablet (768px): Layout adjusts
- [ ] Desktop (1024px): Full layout
- [ ] Wide (1440px+): Content constrained

**Test Elements**:
- [ ] Hero block responsive
- [ ] Header menu collapses on mobile
- [ ] Images scale properly
- [ ] Text remains readable
- [ ] Buttons touchable (min 44px)

✅ **Pass**: Responsive on all devices  
❌ **Fail**: Adjust Tailwind classes

---

### 10. Multi-Block Test

**Objective**: Test multiple custom blocks on one page

```bash
# Create 3 different blocks
npm run make:block features
npm run make:block pricing
npm run make:block testimonials
```

1. **Create New Page**
2. **Add All Blocks**:
   - Hero Section
   - Features
   - Pricing
   - Testimonials

3. **Verify**:
   - [ ] All blocks render
   - [ ] No conflicts between blocks
   - [ ] Styles don't clash
   - [ ] Page loads fast

✅ **Pass**: Multiple blocks work together  
❌ **Fail**: Check for CSS specificity issues

---

### 11. Development Mode Test

**Objective**: Verify HMR (Hot Module Reload) works

```bash
npm run dev
```

**Expected Output**:
```
VITE v5.0.0  ready in 543 ms

➜  Local:   http://localhost:5173/
➜  Network: use --host to expose
```

**Test HMR**:
1. Keep dev server running
2. Edit `resources/css/app.css`
3. Add: `.test { color: red; }`
4. Save file
5. Watch browser auto-reload

✅ **Pass**: Changes reflect instantly  
❌ **Fail**: Check Vite configuration

---

### 12. ACF Fields Test

**Objective**: Verify ACF integration

1. **Edit Test Block Fields**
   - File: `app/Fields/TestBlockFields.php`
   - Add a new field:
   ```php
   [
       'key' => 'field_test_color',
       'label' => 'Color',
       'name' => 'color',
       'type' => 'color_picker',
   ],
   ```

2. **Rebuild** (if needed)
3. **Edit Block in WordPress**
   - Should see new "Color" field
   - Pick a color
   - Verify it saves

4. **Display in Template**
   - Edit `blocks/test-block/render.php`
   - Add: `<?php $color = get_field('color'); ?>`
   - Use the color in HTML

✅ **Pass**: ACF fields work perfectly  
❌ **Fail**: Check ACF PRO license

---

### 13. Production Build Test

**Objective**: Verify production optimization

```bash
# Clean build
rm -rf dist/
npm run build

# Check output
ls -lh dist/

# File sizes should be minimal
# CSS: ~15-50KB
# JS: ~2-10KB
```

**Verify Minification**:
```bash
# CSS should be minified (no whitespace)
head -c 200 dist/app.css

# JS should be minified
head -c 200 dist/app.js
```

✅ **Pass**: Assets are minified  
❌ **Fail**: Check Vite config

---

## Common Issues and Solutions

### Issue: "ACF blocks not showing"

**Solution**:
```bash
# 1. Check ACF PRO is active
wp plugin list

# 2. Refresh WordPress admin
# Press Ctrl+R

# 3. Clear cache
# Clear browser cache
# Clear WordPress cache if using caching plugin
```

### Issue: "Tailwind classes not working"

**Solution**:
```bash
# Rebuild assets
npm run build

# Check tailwind.config.js content paths
# Make sure it includes your PHP files
```

### Issue: "Assets not loading"

**Solution**:
```bash
# 1. Verify dist/ exists
ls dist/

# 2. Check file permissions
chmod -R 755 dist/

# 3. Rebuild
npm run build

# 4. Clear browser cache
```

### Issue: "npm install fails"

**Solution**:
```bash
# Clear npm cache
npm cache clean --force

# Remove node_modules
rm -rf node_modules package-lock.json

# Reinstall
npm install
```

---

## Final Checklist

Before considering testing complete:

- [ ] Theme activates without errors
- [ ] Assets build successfully
- [ ] CLI generates blocks correctly
- [ ] Blocks appear in WordPress
- [ ] Hero block works perfectly
- [ ] Tailwind classes apply
- [ ] Performance is optimized
- [ ] Responsive design works
- [ ] Multiple blocks work together
- [ ] HMR works in dev mode
- [ ] ACF fields integrate properly
- [ ] Production build is optimized

---

## 🎉 Success Criteria

**All tests pass if**:

1. ✅ Theme installs and activates
2. ✅ npm install completes
3. ✅ npm run build succeeds
4. ✅ CLI creates blocks automatically
5. ✅ Blocks appear in WordPress
6. ✅ Hero block renders correctly
7. ✅ Tailwind CSS works
8. ✅ Performance is excellent
9. ✅ Responsive design functions
10. ✅ No console errors
11. ✅ ACF fields work
12. ✅ Production build optimizes

---

## Need Help?

If tests fail:
1. Check error messages carefully
2. Review relevant documentation
3. Verify all prerequisites
4. Try the solutions provided above
5. Check browser console for errors
6. Review server error logs

---

**Happy Testing! 🚀**
