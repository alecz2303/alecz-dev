import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/projects.css',
                'resources/css/services.css',
                'resources/css/chatbot.css',
                'resources/css/case-media.css',
                'resources/css/localization.css',
                'resources/css/microinteractions.css',
                'resources/css/mockups.css',
                'resources/css/kolt.css',
                'resources/js/app.js',
                'resources/js/services.js',
                'resources/js/contact-handoff.js',
                'resources/js/microinteractions.js',
                'resources/js/kolt.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
