import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import inertia from '@inertiajs/vite';
import fs from 'node:fs';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
        vue({
            template: {
                compilerOptions: {
                    isCustomElement: (tag) => tag.startsWith('el-'),
                },
            },
        }),
        inertia(),
    ],
    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        origin: 'https://taskmanager.local:5173',
        https: {
            cert: fs.readFileSync('/etc/nginx/certs/taskmanager.local.pem'),
            key: fs.readFileSync('/etc/nginx/certs/taskmanager.local-key.pem'),
        },
        cors: {
            origin: 'https://taskmanager.local',
        },

        ws: {
            host: 'taskmanager.local',
            protocol: 'wss',
        },
        watch: {
            usePolling: true,
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
