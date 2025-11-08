import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import {globSync} from "glob";

export default defineConfig({
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    video: [
                        'video.js',
                        'videojs-contrib-quality-levels',
                        'videojs-hls-quality-selector'
                    ],
                    sweetalert: ['sweetalert2'],
                    axios: ['axios'],
                },
            },
        },


        outDir:"public_html/build",
        //     /*  assetsDir:"minified",
        //
        //       minify: 'terser',
        //       terserOptions: {
        //           compress: {
        //               defaults:false,
        //           },
        //           toplevel:true,
        //           keep_fnames:true,
        //           keep_classnames:true,
        //       },
        //       rollupOptions:{
        //           treeshake:false
        //       }*!/
        //       */
        refresh:true
    },
    plugins: [

        laravel({
            input: [
                'Lareon/CMS/resources/css/app.css', 'Lareon/CMS/resources/js/app.js','Lareon/CMS/resources/js/javascript.js',
                'Lareon/CMS/resources/css/panel.css', 'Lareon/CMS/resources/js/panel.js',
                ...globSync('Lareon/Modules/*/resources/js/app.js'),
                ...globSync('Lareon/Modules/*/resources/css/app.css'),

                'resources/css/app.css','resources/css/theme.css', 'resources/js/app.js', 'resources/js/theme.js'
                , 'resources/js/slider.js',
            ],
            publicDirectory: 'public_html',
            refresh: true,
        }),
        tailwindcss(),
    ],
});
