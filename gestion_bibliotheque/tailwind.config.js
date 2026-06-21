import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';


/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/**/*.php',
        './node_modules/preline/dist/*.js',
    ],



    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                bookly: {
                    olive: '#B5C99A',
                    pink: '#FFE5EC',
                    black: '#0F172A',
                    bg: '#FFFFFF',
                    gray: '#F0F2F5',
                }
            }
        },
    },

    plugins: [
        forms,
        require('preline/plugin'),
    ],
};
