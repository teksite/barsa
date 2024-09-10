/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './resources/views/**/*.blade.php',
        "./resources/**/*.js",
        './Modules/*/resources/views/**/*.blade.php',
        './Modules/*/resources/assets/**/*.js'
    ],
    theme: {
        extend: {
            backgroundImage: {
                'admin-1': "url('/public/admin/images/admin-1.jpg')",
                'back-1': "url('/public/admin/images/background-1.jpg')",
                'panel-header':"url('/public/admin/images/background-1.jpg')",
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',

                'no-access-video': "url('/public/admin/images/digital-wave.jpg')",

                'theme-1': "url('/public/uploads/images/site/background-1.png')",
                'theme-2': "url('/public/uploads/images/site/background-2.png')",
                'theme-3': "url('/public/uploads/images/site/background-3.png')",
                'theme-4': "url('/public/uploads/images/site/background-4.svg')",
                'theme-5': "url('/public/uploads/images/site/grid-background.png')",
                'theme-6': "url('/public/uploads/images/site/background-6.jpg')",
                'theme-7': "url('/public/uploads/images/site/background-7.jpg')",

                'theme-process': "url('/public/uploads/images/pages/bg-process-flow.png')",


            },
            aspectRatio: {
                '4/1': '4/1',
                '2/1': '2 / 1',
                '1/4': '1 / 4',
                '3/1': '3 / 1',
                '3/2': '3 / 2',
                '2/3': '2 / 3',
                '1/3': '1 / 3'
            },
            minHeight: {
                '1/2': '50%',
                'screen-1/4': '20vh',
                'screen-1/3': '33vh',
                'screen-2/3': '66vh',
                'screen-1/2': '50vh',
                'screen-3/4': '75vh'
            },
            height: {
                '1/2': '50%',
                'screen-1/4': '20vh',
                'screen-1/2': '50vh',
                'screen-1/3': '33vh',
                'screen-2/3': '66vh',
                'screen-3/4': '75vh'
            },
            fontFamily: {
                'artin': ['artin', 'Vazirmatn', 'sans-serif'],
                'vazir': ['Vazirmatn', 'sans-serif']
            },
            colors: {
                primary: {
                    50: '#A2D2F9',
                    100: '#93C2EB',
                    200: '#83B2DC',
                    300: '#74A2CE',
                    400: '#6592BF',
                    500: '#5583B1',
                    600: '#4673A2',
                    700: '#376394',
                    800: '#275385',
                    900: '#184377',
                    950: '#0d294b',
                },
                secondary: {
                    50: '#fff7ed',
                    100: '#ffedd5',
                    200: '#fed7aa',
                    300: '#fdba74',
                    400: '#f97316',
                    500: '#f97316',
                    600: '#ea580c',
                    700: '#c2410c',
                    800: '#9a3412',
                    900: '#431407',
                }
            },

        },
    },
    plugins: [],
}

