import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                outfit: ['Outfit', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                indigo: {
                    50: '#f5f7ff',
                    100: '#ebf0ff',
                    200: '#dce3ff',
                    300: '#c2cdff',
                    400: '#9cb0ff',
                    500: '#6e8aff',
                    600: '#4361ee',
                    650: '#3a0ca3',
                    700: '#300a87',
                    800: '#240866',
                    900: '#190647',
                    950: '#0b0221',
                },
            },
        },
    },

    plugins: [forms],
};
