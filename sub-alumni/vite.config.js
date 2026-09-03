import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/redesign.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        host: true, // Expose ke network
    },
});
