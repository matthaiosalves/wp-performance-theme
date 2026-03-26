# Usage Examples

Real-world examples of how to use Performance Pro Theme.

## Example 1: Creating a Landing Page

### Step 1: Generate Required Blocks

```bash
npm run make:block hero
npm run make:block features
npm run make:block testimonials
npm run make:block cta
```

### Step 2: Customize Hero Block

Edit `blocks/hero/render.php`:

```php
<?php
$title = get_field('title') ?: 'Transform Your Business';
$subtitle = get_field('subtitle') ?: 'The Future Is Here';
$description = get_field('description');
$cta_text = get_field('cta_text');
$cta_url = get_field('cta_url');
$background = get_field('background_image');
?>

<section class="<?php echo esc_attr($class); ?> relative min-h-screen flex items-center justify-center">
    <?php if ($background): ?>
        <div class="absolute inset-0 z-0">
            <img src="<?php echo esc_url($background['url']); ?>" 
                 alt="<?php echo esc_attr($background['alt']); ?>"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black opacity-50"></div>
        </div>
    <?php endif; ?>
    
    <div class="relative z-10 container mx-auto px-4 text-center text-white">
        <?php if ($subtitle): ?>
            <p class="text-blue-300 font-semibold text-sm uppercase tracking-wide mb-4">
                <?php echo esc_html($subtitle); ?>
            </p>
        <?php endif; ?>
        
        <h1 class="text-5xl md:text-7xl font-bold mb-6">
            <?php echo esc_html($title); ?>
        </h1>
        
        <?php if ($description): ?>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto text-gray-200">
                <?php echo esc_html($description); ?>
            </p>
        <?php endif; ?>
        
        <?php if ($cta_text && $cta_url): ?>
            <a href="<?php echo esc_url($cta_url); ?>" 
               class="inline-block px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition-all transform hover:scale-105">
                <?php echo esc_html($cta_text); ?>
            </a>
        <?php endif; ?>
    </div>
</section>
```

### Step 3: Create Features Block

Edit `app/Fields/FeaturesFields.php`:

```php
'fields' => [
    [
        'key' => 'field_features_heading',
        'label' => 'Section Heading',
        'name' => 'heading',
        'type' => 'text',
    ],
    [
        'key' => 'field_features_items',
        'label' => 'Features',
        'name' => 'features',
        'type' => 'repeater',
        'sub_fields' => [
            [
                'key' => 'field_feature_icon',
                'label' => 'Icon',
                'name' => 'icon',
                'type' => 'image',
            ],
            [
                'key' => 'field_feature_title',
                'label' => 'Title',
                'name' => 'title',
                'type' => 'text',
            ],
            [
                'key' => 'field_feature_description',
                'label' => 'Description',
                'name' => 'description',
                'type' => 'textarea',
            ],
        ],
    ],
],
```

Edit `blocks/features/render.php`:

```php
<?php
$heading = get_field('heading');
$features = get_field('features');
?>

<section class="<?php echo esc_attr($class); ?> py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <?php if ($heading): ?>
            <h2 class="text-4xl font-bold text-center mb-16">
                <?php echo esc_html($heading); ?>
            </h2>
        <?php endif; ?>
        
        <?php if ($features): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($features as $feature): ?>
                    <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow">
                        <?php if ($feature['icon']): ?>
                            <img src="<?php echo esc_url($feature['icon']['url']); ?>" 
                                 alt="<?php echo esc_attr($feature['icon']['alt']); ?>"
                                 class="w-16 h-16 mb-4">
                        <?php endif; ?>
                        
                        <h3 class="text-2xl font-bold mb-3">
                            <?php echo esc_html($feature['title']); ?>
                        </h3>
                        
                        <p class="text-gray-600 leading-relaxed">
                            <?php echo esc_html($feature['description']); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
```

## Example 2: Blog Post Layout

### Custom Single Post Template

Create `single.php`:

```php
<?php
get_header();
?>

<main class="py-12">
    <div class="container mx-auto px-4">
        <?php while (have_posts()): the_post(); ?>
            
            <article class="max-w-4xl mx-auto">
                <!-- Featured Image -->
                <?php if (has_post_thumbnail()): ?>
                    <div class="mb-8 rounded-xl overflow-hidden">
                        <?php the_post_thumbnail('full', ['class' => 'w-full h-auto']); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Post Meta -->
                <div class="flex items-center gap-4 text-sm text-gray-600 mb-6">
                    <time datetime="<?php echo get_the_date('c'); ?>">
                        <?php echo get_the_date(); ?>
                    </time>
                    <span>•</span>
                    <span><?php the_author(); ?></span>
                    <span>•</span>
                    <span><?php echo get_the_category_list(', '); ?></span>
                </div>
                
                <!-- Title -->
                <h1 class="text-5xl font-bold mb-8 leading-tight">
                    <?php the_title(); ?>
                </h1>
                
                <!-- Content -->
                <div class="prose prose-lg max-w-none">
                    <?php the_content(); ?>
                </div>
                
                <!-- Tags -->
                <?php if (has_tag()): ?>
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <div class="flex flex-wrap gap-2">
                            <?php the_tags('', ''); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </article>
            
        <?php endwhile; ?>
    </div>
</main>

<?php
get_footer();
```

## Example 3: Custom Block with Advanced Fields

### Pricing Table Block

```bash
npm run make:block pricing-table
```

Edit `app/Fields/PricingTableFields.php`:

```php
'fields' => [
    [
        'key' => 'field_pricing_plans',
        'label' => 'Pricing Plans',
        'name' => 'plans',
        'type' => 'repeater',
        'layout' => 'block',
        'sub_fields' => [
            [
                'key' => 'field_plan_name',
                'label' => 'Plan Name',
                'name' => 'name',
                'type' => 'text',
            ],
            [
                'key' => 'field_plan_price',
                'label' => 'Price',
                'name' => 'price',
                'type' => 'text',
            ],
            [
                'key' => 'field_plan_period',
                'label' => 'Period',
                'name' => 'period',
                'type' => 'text',
                'default_value' => 'per month',
            ],
            [
                'key' => 'field_plan_features',
                'label' => 'Features',
                'name' => 'features',
                'type' => 'wysiwyg',
                'toolbar' => 'basic',
            ],
            [
                'key' => 'field_plan_featured',
                'label' => 'Featured Plan',
                'name' => 'featured',
                'type' => 'true_false',
            ],
            [
                'key' => 'field_plan_button_text',
                'label' => 'Button Text',
                'name' => 'button_text',
                'type' => 'text',
                'default_value' => 'Get Started',
            ],
            [
                'key' => 'field_plan_button_url',
                'label' => 'Button URL',
                'name' => 'button_url',
                'type' => 'url',
            ],
        ],
    ],
],
```

Edit `blocks/pricing-table/render.php`:

```php
<?php
$plans = get_field('plans');
?>

<section class="<?php echo esc_attr($class); ?> py-20">
    <div class="container mx-auto px-4">
        <?php if ($plans): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <?php foreach ($plans as $plan): ?>
                    <div class="<?php echo $plan['featured'] ? 'transform md:-translate-y-4 md:scale-105' : ''; ?> 
                                bg-white rounded-2xl shadow-xl overflow-hidden">
                        
                        <?php if ($plan['featured']): ?>
                            <div class="bg-blue-600 text-white text-center py-2 font-semibold">
                                Most Popular
                            </div>
                        <?php endif; ?>
                        
                        <div class="p-8">
                            <h3 class="text-2xl font-bold mb-4">
                                <?php echo esc_html($plan['name']); ?>
                            </h3>
                            
                            <div class="mb-6">
                                <span class="text-5xl font-bold">
                                    <?php echo esc_html($plan['price']); ?>
                                </span>
                                <span class="text-gray-600 ml-2">
                                    <?php echo esc_html($plan['period']); ?>
                                </span>
                            </div>
                            
                            <div class="mb-8 text-gray-700">
                                <?php echo wp_kses_post($plan['features']); ?>
                            </div>
                            
                            <a href="<?php echo esc_url($plan['button_url']); ?>" 
                               class="block w-full text-center py-3 <?php echo $plan['featured'] ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-200 hover:bg-gray-300'; ?> 
                                      text-<?php echo $plan['featured'] ? 'white' : 'gray-900'; ?> font-semibold rounded-lg transition-colors">
                                <?php echo esc_html($plan['button_text']); ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
```

## Example 4: Adding Custom JavaScript to a Block

Edit `blocks/testimonials/index.js`:

```javascript
document.addEventListener('DOMContentLoaded', () => {
  const testimonialBlocks = document.querySelectorAll('.block-testimonials');
  
  testimonialBlocks.forEach(block => {
    const slides = block.querySelectorAll('.testimonial-slide');
    const prevBtn = block.querySelector('[data-prev]');
    const nextBtn = block.querySelector('[data-next]');
    let currentSlide = 0;
    
    function showSlide(index) {
      slides.forEach(slide => slide.classList.add('hidden'));
      slides[index].classList.remove('hidden');
    }
    
    if (prevBtn && nextBtn) {
      prevBtn.addEventListener('click', () => {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
      });
      
      nextBtn.addEventListener('click', () => {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
      });
    }
    
    // Auto-advance slides
    setInterval(() => {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    }, 5000);
  });
});
```

## Example 5: Custom Tailwind Components

Edit `resources/css/app.css`:

```css
@layer components {
  /* Card Component */
  .card {
    @apply bg-white rounded-lg shadow-md overflow-hidden;
  }
  
  .card-header {
    @apply p-6 border-b border-gray-200;
  }
  
  .card-body {
    @apply p-6;
  }
  
  .card-footer {
    @apply p-6 bg-gray-50 border-t border-gray-200;
  }
  
  /* Button Variants */
  .btn {
    @apply inline-block px-6 py-3 font-semibold rounded-lg transition-all duration-200;
  }
  
  .btn-primary {
    @apply bg-blue-600 hover:bg-blue-700 text-white;
  }
  
  .btn-secondary {
    @apply bg-gray-600 hover:bg-gray-700 text-white;
  }
  
  .btn-outline {
    @apply border-2 border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white;
  }
  
  /* Form Elements */
  .form-input {
    @apply w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent;
  }
  
  .form-label {
    @apply block text-sm font-semibold text-gray-700 mb-2;
  }
}
```

## Tips & Tricks

### 1. Adding Animation on Scroll

Install AOS library or use Intersection Observer:

```javascript
// In resources/js/app.js
const observeElements = () => {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-fade-in');
      }
    });
  });
  
  document.querySelectorAll('[data-animate]').forEach(el => {
    observer.observe(el);
  });
};

document.addEventListener('DOMContentLoaded', observeElements);
```

### 2. Conditional Block Rendering

```php
<?php
// In render.php
$show_section = get_field('show_section');

if (!$show_section) {
    return; // Don't render anything
}
?>
```

### 3. Block Nesting

```php
<?php
// Allow InnerBlocks in your block
$allowed_blocks = ['core/heading', 'core/paragraph', 'acf/custom-block'];
$template = [
    ['core/heading', ['placeholder' => 'Add a heading...']],
    ['core/paragraph', ['placeholder' => 'Add content...']],
];
?>

<div class="<?php echo esc_attr($class); ?>">
    <?php echo '<InnerBlocks allowedBlocks="' . esc_attr(json_encode($allowed_blocks)) . '" template="' . esc_attr(json_encode($template)) . '" />'; ?>
</div>
```

---

These examples should give you a solid foundation for building with Performance Pro Theme!
