# Changelog

All notable changes to this project will be documented in this file.

## [1.0.0] - 2024-01-01

### Added
- Initial release
- ACF PRO integration for custom Gutenberg blocks
- Tailwind CSS with proper purge configuration
- Vite build system with HMR support
- Automatic block registration system
- CLI block generator (`npm run make:block`)
- Hero block example with full ACF field definitions
- Performance optimizations (no jQuery, deferred scripts, etc.)
- Mobile-first responsive design
- Accessible HTML structure
- Modern PHP autoloading (PSR-4)
- Custom enqueue system with cache busting
- Modular architecture for scalability

### Features
- Zero-configuration block creation
- Server-side rendering for optimal performance
- Hot module reloading in development
- Automatic Tailwind CSS purging
- File-based asset versioning
- Clean, semantic HTML output
- WCAG accessibility compliance

### Developer Experience
- Comprehensive documentation
- Quick start guide
- Clear project structure
- Reusable component system
- Easy customization
- Professional code organization

---

## [Unreleased]

### Planned Features
- [ ] Additional block examples (testimonials, pricing, features)
- [ ] Dark mode support
- [ ] Advanced ACF field types (repeater, gallery)
- [ ] Block patterns library
- [ ] Theme customizer integration
- [ ] WooCommerce compatibility
- [ ] Multi-language support (WPML/Polylang)
- [ ] Advanced animation system
- [ ] Custom shortcodes
- [ ] Widget areas

---

## How to Maintain This Changelog

When making changes:

1. Add entries under [Unreleased]
2. Categorize changes:
   - `Added` for new features
   - `Changed` for changes in existing functionality
   - `Deprecated` for soon-to-be removed features
   - `Removed` for removed features
   - `Fixed` for bug fixes
   - `Security` for security patches

3. When releasing a new version:
   - Move [Unreleased] items to new version section
   - Add release date
   - Update version in style.css and package.json

---

**Note:** This project follows [Semantic Versioning](https://semver.org/).

- MAJOR version when you make incompatible API changes
- MINOR version when you add functionality in a backward compatible manner
- PATCH version when you make backward compatible bug fixes
