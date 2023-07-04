import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
                'resources/js/nifty/tags.min.js',
                'resources/js/nifty/popper.min.js',
                'resources/js/nifty/nifty.min.js',
                'resources/js/nifty/chart.min.js',
                'resources/js/nifty/demo-purpose-only.min.js',
                'resources/js/nifty/bootstrap.min.js',
            ],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
});
