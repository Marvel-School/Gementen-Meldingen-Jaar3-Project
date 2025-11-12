import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import { resolve } from 'path';
import { visualizer } from 'rollup-plugin-visualizer';
import viteCompression from 'vite-plugin-compression';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/css/admin-high-contrast.css',
                'resources/css/admin-mobile.css',
                'resources/css/navigation-fix.css',
                'resources/js/app.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
        // Bundle analyzer for development
        process.env.ANALYZE && visualizer({
            filename: 'dist/stats.html',
            open: true,
            gzipSize: true,
            brotliSize: true,
        }),
        // Gzip compression for production
        process.env.NODE_ENV === 'production' && viteCompression({
            algorithm: 'gzip',
            ext: '.gz',
        }),
        // Brotli compression for production
        process.env.NODE_ENV === 'production' && viteCompression({
            algorithm: 'brotliCompress',
            ext: '.br',
        }),
    ].filter(Boolean),
    resolve: {
        alias: {
            '@': resolve(__dirname, 'resources/js'),
            '@/components': resolve(__dirname, 'resources/js/components'),
            '@/lib': resolve(__dirname, 'resources/js/lib'),
        },
    },
    build: {
        // Enable minification (use esbuild for better performance)
        minify: 'esbuild',
        // Target modern browsers for better optimization
        target: 'es2020',
        // Enable gzip compression
        rollupOptions: {
            output: {
                manualChunks: (id) => {
                    // Vendor libraries
                    if (id.includes('node_modules')) {
                        if (id.includes('leaflet')) return 'leaflet';
                        if (id.includes('axios')) return 'vendor';
                        if (id.includes('lucide-react')) return 'icons';
                        if (id.includes('class-variance-authority') || 
                            id.includes('clsx') || 
                            id.includes('tailwind-merge')) return 'ui-utils';
                        return 'vendor';
                    }
                    
                    // shadcn/ui components
                    if (id.includes('resources/js/components/ui/')) {
                        return 'ui-components';
                    }
                    
                    // Compound components
                    if (id.includes('resources/js/components/compound/')) {
                        return 'compound-components';
                    }
                    
                    // Map-related modules
                    if (id.includes('map') || id.includes('location')) {
                        return 'map';
                    }
                },
                // Optimize chunk names for caching
                chunkFileNames: (chunkInfo) => {
                    const facadeModuleId = chunkInfo.facadeModuleId 
                        ? chunkInfo.facadeModuleId.split('/').pop().replace('.js', '') 
                        : 'chunk';
                    return `js/${facadeModuleId}-[hash].js`;
                },
                assetFileNames: (assetInfo) => {
                    const info = assetInfo.name.split('.');
                    const ext = info[info.length - 1];
                    if (/\.(css)$/.test(assetInfo.name)) {
                        return `css/[name]-[hash].${ext}`;
                    }
                    return `assets/[name]-[hash].${ext}`;
                },
            },
        },
        // Optimize chunk size
        chunkSizeWarningLimit: 500,
        // Enable source maps for debugging (disable in production)
        sourcemap: process.env.NODE_ENV !== 'production',
        // Enable CSS code splitting
        cssCodeSplit: true,
        // Optimize assets
        assetsInlineLimit: 4096,
    },
    // Optimize dependencies
    optimizeDeps: {
        include: [
            'leaflet', 
            'axios', 
            'class-variance-authority', 
            'clsx', 
            'tailwind-merge',
            'lucide-react'
        ],
        exclude: ['@vite/client', '@vite/env'],
    },
    // Enable CSS code splitting and optimization
    css: {
        devSourcemap: true,
        postcss: {
            plugins: [
                // CSS optimization is handled by PostCSS config
            ]
        }
    },
    // Performance optimizations
    esbuild: {
        // Remove console.log in production
        drop: process.env.NODE_ENV === 'production' ? ['console', 'debugger'] : [],
    },
});
