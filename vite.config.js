import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'Modules/Main/resources/assets/js/daynightmode.js', 'Modules/Main/resources/assets/js/tkicon.js',

                'Modules/Main/resources/assets/css/admin.css', 'Modules/Main/resources/assets/js/admin.js',
                'Modules/Main/resources/assets/css/panel.css', 'Modules/Main/resources/assets/js/panel.js',
                'resources/css/client.css', 'resources/js/client.js', 'resources/font/font.css',
                'resources/css/app.css', 'resources/js/app.js',

                'Modules/Menu/resources/assets/css/dragula.css', 'Modules/Menu/resources/assets/js/admin-menu.js',

                'Modules/Captcha/resources/assets/js/client.js',
                'Modules/Form/resources/assets/js/client.js',
                'Modules/Widget/resources/assets/js/client.js',
                'Modules/Academy/resources/assets/js/admin-academy.js',


            ],
            refresh: true,
        }),
    ],
});
