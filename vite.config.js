import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/dist/cookie-consent.css',
            ],
            refresh: true,
        }),
    ],
});
