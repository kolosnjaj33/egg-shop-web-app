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
            colors: {
                olive: {
                    DEFAULT: '#5C6B3A',
                    dark: '#4A572E',
                },
                leaf: '#3E6B45',
                yolk: '#E4B423',
                soil: {
                    DEFAULT: '#4A2E1F',
                    soft: '#6B4A38',
                },
                cream: {
                    DEFAULT: '#F6F1E6',
                    deep: '#EBE3D2',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Trirong', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};
