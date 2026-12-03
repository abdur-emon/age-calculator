import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.ts', 'resources/js/nav.ts', 'resources/js/footer.ts'],
            refresh: true,
            // Downloaded at build time and served from /build, so visitors never
            // contact Google. Rendered in the page <head> by the @fonts directive.
            fonts: [
                // Only the weights the pages use (both families are variable fonts,
                // so each is a single file and one preload covers every weight).
                google('Inter', {
                    weights: [400, 500, 700, 800, 900],
                    preload: [{ weight: 400 }],
                }),
                google('JetBrains Mono', {
                    weights: [400, 600],
                    preload: [{ weight: 400 }],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
