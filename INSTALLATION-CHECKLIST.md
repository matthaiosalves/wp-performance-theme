# Installation Checklist

Use this checklist to ensure proper installation of Performance Pro Theme.

## ☑️ Pre-Installation

- [ ] WordPress 6.0+ installed
- [ ] PHP 8.0+ available
- [ ] Node.js 18+ and npm 9+ installed on local machine
- [ ] ACF PRO plugin purchased and downloaded
- [ ] FTP/SSH access or WordPress admin access

## ☑️ Theme Installation

- [ ] Theme uploaded to `/wp-content/themes/`
- [ ] Theme activated in WordPress Admin
- [ ] No PHP errors in WordPress debug log
- [ ] Theme appears in Appearance → Themes

## ☑️ Plugin Installation

- [ ] ACF PRO installed
- [ ] ACF PRO activated
- [ ] ACF PRO license key entered and validated
- [ ] No plugin conflicts detected

## ☑️ Asset Build

```bash
cd wp-content/themes/performance-pro-theme
npm install
npm run build
```

- [ ] `npm install` completed without errors
- [ ] `node_modules/` directory created
- [ ] `npm run build` completed successfully
- [ ] `dist/app.css` file exists
- [ ] `dist/app.js` file exists
- [ ] `dist/.vite/manifest.json` exists

## ☑️ Frontend Verification

- [ ] Homepage loads without errors
- [ ] CSS is applied (check with browser inspector)
- [ ] JavaScript loads without console errors
- [ ] Header displays correctly
- [ ] Footer displays correctly
- [ ] Mobile menu works (if applicable)

## ☑️ Block System Verification

### Test Hero Block

- [ ] Create a new page
- [ ] Add "Hero Section" block via block inserter
- [ ] Block appears in editor
- [ ] Fill in hero fields (title, text, etc.)
- [ ] Preview shows block correctly
- [ ] Publish page
- [ ] Frontend displays hero block correctly
- [ ] Hero block is responsive on mobile

### Test Block Generator

```bash
npm run make:block test
```

- [ ] Command runs without errors
- [ ] `blocks/test/` directory created
- [ ] `block.json` file exists
- [ ] `render.php` file exists
- [ ] `index.css` file exists
- [ ] `index.js` file exists
- [ ] `app/Fields/TestFields.php` created
- [ ] Refresh WordPress admin
- [ ] "Test" block appears in block inserter
- [ ] Block can be added to pages

## ☑️ Performance Checks

- [ ] Page load time < 2 seconds
- [ ] CSS file size < 100KB (check dist/app.css)
- [ ] JS file size < 50KB (check dist/app.js)
- [ ] No jQuery loaded (check browser network tab)
- [ ] JavaScript is deferred
- [ ] Images lazy load (if any)
- [ ] Lighthouse score > 90 (run in Chrome DevTools)

## ☑️ Development Environment

- [ ] `npm run dev` starts Vite dev server
- [ ] HMR (Hot Module Replacement) works
- [ ] CSS changes reflect instantly
- [ ] No CORS errors in console
- [ ] Can access http://localhost:5173

## ☑️ Browser Compatibility

Test in major browsers:

- [ ] Chrome/Chromium (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)
- [ ] Mobile Safari (iOS)
- [ ] Mobile Chrome (Android)

## ☑️ Responsive Design

Test at breakpoints:

- [ ] Mobile (320px-767px)
- [ ] Tablet (768px-1023px)
- [ ] Desktop (1024px+)
- [ ] Large Desktop (1920px+)

## ☑️ SEO & Accessibility

- [ ] Page titles display correctly
- [ ] Meta descriptions work (via SEO plugin)
- [ ] Headings hierarchy is correct (H1, H2, H3...)
- [ ] Images have alt text
- [ ] Links are keyboard accessible
- [ ] Color contrast passes WCAG AA
- [ ] Forms are accessible (if any)

## ☑️ Common Issues Resolved

If you encounter issues, check these:

### Assets Not Loading
- [ ] Run `npm run build` again
- [ ] Check file permissions on `dist/` folder
- [ ] Clear WordPress cache
- [ ] Clear browser cache
- [ ] Check `.htaccess` for blocking rules

### Blocks Not Appearing
- [ ] ACF PRO is activated
- [ ] No JavaScript errors in console
- [ ] Block files exist in `blocks/` directory
- [ ] WordPress admin refreshed (Ctrl+R)

### Styles Not Applied
- [ ] Tailwind purge paths are correct in `tailwind.config.js`
- [ ] Classes are in PHP files (not variables or database)
- [ ] `npm run build` completed successfully
- [ ] Browser cache cleared

### CLI Not Working
- [ ] Node.js version is 18+
- [ ] In correct directory (theme root)
- [ ] `scripts/create-block.js` exists
- [ ] Has execute permissions: `chmod +x scripts/create-block.js`

## ☑️ Production Deployment

Before going live:

- [ ] Run `npm run build` for production assets
- [ ] Test on staging environment
- [ ] Backup WordPress database
- [ ] Backup theme files
- [ ] Test all pages and blocks
- [ ] Check mobile responsiveness
- [ ] Run performance audit
- [ ] Enable caching plugin
- [ ] Enable CDN (if applicable)
- [ ] Monitor for errors after launch

## ☑️ Documentation Review

- [ ] Read [README.md](README.md)
- [ ] Read [QUICKSTART.md](QUICKSTART.md)
- [ ] Review [TESTING.md](TESTING.md)
- [ ] Understand [CHANGELOG.md](CHANGELOG.md)

---

## ✅ Installation Complete!

If all items are checked, your Performance Pro Theme is properly installed and ready for development!

**Need help?** Check the troubleshooting section in README.md or QUICKSTART.md.

**Next Steps:**
1. Create custom blocks with `npm run make:block <name>`
2. Customize Tailwind config for your brand
3. Build amazing pages with the block editor!
