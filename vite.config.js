import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        // Enable minification (use esbuild for better performance)
        minify: 'esbuild',
        // Enable gzip compression
        rollupOptions: {
            output: {
                manualChunks: {
                    // Split vendor libraries into separate chunks
                    'leaflet': ['leaflet'],
                    'vendor': ['axios'],
                },
            },
        },
        // Optimize chunk size
        chunkSizeWarningLimit: 1000,
        // Enable source maps for debugging (disable in production)
        sourcemap: process.env.NODE_ENV !== 'production',
    },
    // Optimize dependencies
    optimizeDeps: {
        include: ['leaflet', 'axios'],
    },
    // Enable CSS code splitting
    css: {
        devSourcemap: true,
    },
});
