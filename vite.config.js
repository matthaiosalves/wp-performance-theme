import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
  // Base public path
  base: './',
  
  // Build configuration
  build: {
    // Output directory
    outDir: 'dist',
    
    // Empty output directory before building
    emptyOutDir: true,
    
    // Generate manifest for WordPress integration
    manifest: true,
    
    // Rollup options
    rollupOptions: {
      input: {
        app: resolve(__dirname, 'resources/js/app.js'),
      },
      output: {
        // Manual chunk splitting for better caching
        manualChunks: undefined,
        
        // Asset file naming
        assetFileNames: (assetInfo) => {
          const info = assetInfo.name.split('.');
          const ext = info[info.length - 1];
          
          if (/\.(css)$/.test(assetInfo.name)) {
            return 'app.css';
          }
          
          if (/\.(png|jpe?g|gif|svg|webp)$/.test(assetInfo.name)) {
            return 'images/[name].[hash][extname]';
          }
          
          return 'assets/[name].[hash][extname]';
        },
        
        // Entry file naming
        entryFileNames: 'app.js',
        
        // Chunk file naming
        chunkFileNames: 'chunks/[name].[hash].js',
      },
    },
    
    // Minification
    minify: 'terser',
    terserOptions: {
      compress: {
        drop_console: false, // Set to true in production to remove console.log
        drop_debugger: true,
      },
    },
    
    // Source maps for debugging (disable in production)
    sourcemap: false,
  },
  
  // CSS configuration
  css: {
    postcss: './postcss.config.js',
  },
  
  // Server configuration for development
  server: {
    // Port for Vite dev server
    port: 5173,
    
    // Enable HMR
    hmr: {
      host: 'localhost',
    },
    
    // CORS for WordPress development
    cors: true,
    
    // Watch options
    watch: {
      usePolling: true,
    },
  },
  
  // Resolve configuration
  resolve: {
    alias: {
      '@': resolve(__dirname, 'resources'),
      '@css': resolve(__dirname, 'resources/css'),
      '@js': resolve(__dirname, 'resources/js'),
    },
  },
});
