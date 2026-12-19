import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { realpathSync } from 'node:fs';

export default defineConfig({
    // Resolve workspace junctions so Vite's manifest matches Laravel's base_path().
    root: realpathSync(process.cwd()),
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
