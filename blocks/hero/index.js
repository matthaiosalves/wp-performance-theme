/**
 * Hero block JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
  // Initialize hero blocks
  const heroBlocks = document.querySelectorAll('.block-hero');
  
  heroBlocks.forEach(block => {
    // Add any hero-specific JavaScript interactions here
    // For example: animations, parallax effects, etc.
    
    console.log('Hero block initialized:', block.id);
  });
});
