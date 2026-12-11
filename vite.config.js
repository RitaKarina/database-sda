import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/theme.css',
                'resources/js/app.js',
                'resources/css/sda-map.css',
                'resources/js/sda-map.js',
            ],
            refresh: true,
        }),
    ],
});
