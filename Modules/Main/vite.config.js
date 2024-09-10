import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    build: {
        outDir: '../../public/build-main',
        emptyOutDir: true,
        manifest: true,
    },
    plugins: [
        laravel({
            publicDirectory: '../../public',
            buildDirectory: 'build-main',
            input: [
                __dirname + '/resources/assets/css/admin.css',
                __dirname + '/resources/assets/js/admin.js'
            ],
            refresh: true,
        }),
    ],
});

export const paths = [
    'Modules/Main/resources/assets/css/admin.css',
    'Modules/Main/resources/assets/js/admin.js',
];
