import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin-map.js', 'resources/css/filament/admin/theme.css'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0',
        hmr: {
            host: 'localhost',
            clientPort: 5174,
        },
        watch: {
            // Su Docker con volumi Windows gli eventi del filesystem non arrivano: serve il polling,
            // limitato alle sole cartelle utili all'hot reload (grafica e viste) per non appesantire la CPU
            usePolling: true,
            interval: 1000,
            ignored: [
                '**/vendor/**',
                '**/storage/**',
                '**/database/**',
                '**/tests/**',
                '**/app/**',
                '**/bootstrap/**',
                '**/config/**',
                '**/routes/**',
                '**/lang/**',
                '**/public/build/**',
            ],
        },
    },
});
