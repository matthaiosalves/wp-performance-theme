#!/usr/bin/env node

/**
 * Block Generator CLI
 * 
 * Automatically generates ACF-compatible Gutenberg blocks
 * Usage: npm run make:block block-name
 * 
 * @package PerformancePro
 */

const fs = require('fs');
const path = require('path');

// Colors for terminal output
const colors = {
  reset: '\x1b[0m',
  bright: '\x1b[1m',
  green: '\x1b[32m',
  blue: '\x1b[34m',
  yellow: '\x1b[33m',
  red: '\x1b[31m',
  cyan: '\x1b[36m',
};

/**
 * Convert slug to title case
 * Example: "hero-banner" -> "Hero Banner"
 */
function slugToTitle(slug) {
  return slug
    .split('-')
    .map(word => word.charAt(0).toUpperCase() + word.slice(1))
    .join(' ');
}

/**
 * Convert slug to PascalCase for class names
 * Example: "hero-banner" -> "HeroBanner"
 */
function slugToPascalCase(slug) {
  return slug
    .split('-')
    .map(word => word.charAt(0).toUpperCase() + word.slice(1))
    .join('');
}

/**
 * Sanitize block name to slug format
 * Example: "Hero Banner!" -> "hero-banner"
 */
function sanitizeSlug(name) {
  return name
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');
}

/**
 * Generate block.json file
 */
function generateBlockJson(blockSlug, blockTitle) {
  return `{
  "name": "acf/${blockSlug}",
  "title": "${blockTitle}",
  "description": "A custom ${blockTitle} block",
  "category": "layout",
  "icon": "admin-generic",
  "keywords": ["${blockSlug}", "custom"],
  "mode": "preview",
  "supports": {
    "align": ["wide", "full"],
    "mode": false,
    "jsx": false,
    "anchor": true
  },
  "example": {
    "attributes": {
      "mode": "preview",
      "data": {
        "_is_preview": true
      }
    }
  }
}
`;
}

/**
 * Generate render.php file
 */
function generateRenderPhp(blockSlug, blockTitle) {
  const pascalCase = slugToPascalCase(blockSlug);
  
  return `<?php
/**
 * ${blockTitle} Block Template
 * 
 * @package PerformancePro
 * @var string $id Block ID
 * @var string $class Block classes
 * @var array $block Block data
 * @var bool $is_preview Preview mode
 */

// Example: Get ACF fields
// $title = get_field('title') ?: 'Default Title';
// $text = get_field('text') ?: 'Default text content';

?>

<section 
    id="<?php echo esc_attr($id); ?>" 
    class="<?php echo esc_attr($class); ?> block-${blockSlug}"
>
    <div class="container mx-auto px-4 py-12">
        
        <!-- Your block content here -->
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold mb-4">
                ${blockTitle} Block
            </h2>
            <p class="text-gray-600">
                This is a placeholder for your ${blockTitle} block.
                Configure your ACF fields and update this template.
            </p>
        </div>
        
    </div>
</section>
`;
}

/**
 * Generate Fields PHP class
 */
function generateFieldsPhp(blockSlug, blockTitle) {
  const pascalCase = slugToPascalCase(blockSlug);
  
  return `<?php
/**
 * ${blockTitle} Block Fields
 * 
 * ACF field definitions for the ${blockTitle} block
 * 
 * @package PerformancePro
 */

namespace PerformancePro\\Fields;

class ${pascalCase}Fields
{
    /**
     * Register ACF fields for ${blockTitle} block
     */
    public static function register()
    {
        if (!function_exists('acf_add_local_field_group')) {
            return;
        }
        
        acf_add_local_field_group([
            'key' => 'group_${blockSlug}_block',
            'title' => '${blockTitle} Block Fields',
            'fields' => [
                [
                    'key' => 'field_${blockSlug}_title',
                    'label' => 'Title',
                    'name' => 'title',
                    'type' => 'text',
                    'instructions' => 'Enter the block title',
                    'required' => 0,
                    'default_value' => '',
                    'placeholder' => 'Enter title...',
                ],
                [
                    'key' => 'field_${blockSlug}_text',
                    'label' => 'Content',
                    'name' => 'text',
                    'type' => 'textarea',
                    'instructions' => 'Enter the block content',
                    'required' => 0,
                    'default_value' => '',
                    'placeholder' => 'Enter content...',
                    'rows' => 4,
                ],
                // Add more fields as needed
            ],
            'location' => [
                [
                    [
                        'param' => 'block',
                        'operator' => '==',
                        'value' => 'acf/${blockSlug}',
                    ],
                ],
            ],
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'active' => true,
        ]);
    }
}
`;
}

/**
 * Generate index.css file
 */
function generateIndexCss(blockSlug) {
  return `/* ${blockSlug} block specific styles */

.block-${blockSlug} {
  /* Add your custom styles here */
}
`;
}

/**
 * Generate index.js file
 */
function generateIndexJs(blockSlug) {
  return `/**
 * ${blockSlug} block JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
  // Initialize ${blockSlug} blocks
  const blocks = document.querySelectorAll('.block-${blockSlug}');
  
  blocks.forEach(block => {
    // Add your block-specific JavaScript here
    console.log('${blockSlug} block initialized');
  });
});
`;
}

/**
 * Create block directory and files
 */
function createBlock(blockName) {
  // Sanitize and prepare names
  const blockSlug = sanitizeSlug(blockName);
  const blockTitle = slugToTitle(blockSlug);
  const pascalCase = slugToPascalCase(blockSlug);
  
  // Define paths
  const blocksDir = path.join(process.cwd(), 'blocks');
  const blockDir = path.join(blocksDir, blockSlug);
  const fieldsDir = path.join(process.cwd(), 'app', 'Fields');
  
  // Check if blocks directory exists
  if (!fs.existsSync(blocksDir)) {
    console.log(`${colors.red}✗${colors.reset} Blocks directory not found. Make sure you're in the theme root.`);
    process.exit(1);
  }
  
  // Check if block already exists
  if (fs.existsSync(blockDir)) {
    console.log(`${colors.red}✗${colors.reset} Block "${blockSlug}" already exists!`);
    process.exit(1);
  }
  
  // Create Fields directory if it doesn't exist
  if (!fs.existsSync(fieldsDir)) {
    fs.mkdirSync(fieldsDir, { recursive: true });
  }
  
  try {
    // Create block directory
    console.log(`\n${colors.cyan}Creating block: ${blockTitle}${colors.reset}`);
    console.log(`${colors.bright}Slug:${colors.reset} ${blockSlug}\n`);
    
    fs.mkdirSync(blockDir, { recursive: true });
    console.log(`${colors.green}✓${colors.reset} Created directory: ${colors.blue}blocks/${blockSlug}${colors.reset}`);
    
    // Generate files
    const files = [
      {
        name: 'block.json',
        content: generateBlockJson(blockSlug, blockTitle),
      },
      {
        name: 'render.php',
        content: generateRenderPhp(blockSlug, blockTitle),
      },
      {
        name: 'index.css',
        content: generateIndexCss(blockSlug),
      },
      {
        name: 'index.js',
        content: generateIndexJs(blockSlug),
      },
    ];
    
    files.forEach(file => {
      const filePath = path.join(blockDir, file.name);
      fs.writeFileSync(filePath, file.content);
      console.log(`${colors.green}✓${colors.reset} Created file: ${colors.blue}blocks/${blockSlug}/${file.name}${colors.reset}`);
    });
    
    // Generate Fields PHP class
    const fieldsFile = path.join(fieldsDir, `${pascalCase}Fields.php`);
    fs.writeFileSync(fieldsFile, generateFieldsPhp(blockSlug, blockTitle));
    console.log(`${colors.green}✓${colors.reset} Created file: ${colors.blue}app/Fields/${pascalCase}Fields.php${colors.reset}`);
    
    // Success message
    console.log(`\n${colors.green}${colors.bright}✓ Block created successfully!${colors.reset}\n`);
    console.log(`${colors.yellow}Next steps:${colors.reset}`);
    console.log(`  1. Refresh your WordPress admin`);
    console.log(`  2. Edit a page and add the "${blockTitle}" block`);
    console.log(`  3. Configure ACF fields in the block settings`);
    console.log(`  4. Customize the render template: ${colors.blue}blocks/${blockSlug}/render.php${colors.reset}\n`);
    
  } catch (error) {
    console.log(`\n${colors.red}✗ Error creating block:${colors.reset}`, error.message);
    process.exit(1);
  }
}

/**
 * Main CLI function
 */
function main() {
  const args = process.argv.slice(2);
  
  // Display help
  if (args.length === 0 || args[0] === '--help' || args[0] === '-h') {
    console.log(`
${colors.bright}Block Generator CLI${colors.reset}

${colors.cyan}Usage:${colors.reset}
  npm run make:block <block-name>
  node scripts/create-block.js <block-name>

${colors.cyan}Examples:${colors.reset}
  npm run make:block hero
  npm run make:block testimonial-slider
  npm run make:block cta-section

${colors.cyan}Features:${colors.reset}
  • Automatically creates all necessary files
  • Generates ACF field structure
  • Creates block-specific CSS and JS files
  • Uses Tailwind CSS classes by default
  • Zero manual configuration needed

${colors.cyan}What gets created:${colors.reset}
  blocks/<block-name>/
    ├── block.json          (Block configuration)
    ├── render.php          (PHP template with Tailwind)
    ├── index.css           (Block-specific styles)
    └── index.js            (Block-specific JavaScript)
  
  app/Fields/
    └── <BlockName>Fields.php (ACF field definitions)
    `);
    process.exit(0);
  }
  
  const blockName = args[0];
  
  if (!blockName) {
    console.log(`${colors.red}✗ Error: Please provide a block name${colors.reset}`);
    console.log(`Usage: npm run make:block <block-name>`);
    process.exit(1);
  }
  
  createBlock(blockName);
}

// Run the CLI
main();
