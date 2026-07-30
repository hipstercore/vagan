import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Telegram night-mode inspired palette (deep blue-black)
                gray: {
                    50: '#F5F7FA',
                    100: '#E1E6EB',
                    200: '#C8D0DA',
                    300: '#8596A8',
                    400: '#5E6F82',
                    500: '#3D4B5C',
                    600: '#293440',
                    700: '#1A2129',
                    800: '#10151B',
                    900: '#080B0F',
                },
                indigo: {
                    50: '#EAF6FD',
                    100: '#D3ECFB',
                    200: '#A7D9F7',
                    300: '#7BC6F3',
                    400: '#64B5EF',
                    500: '#2AABEE',
                    600: '#1E96D6',
                    700: '#1878AC',
                    800: '#125A82',
                    900: '#0C3C58',
                },
            },
        },
    },

    plugins: [forms],
};
