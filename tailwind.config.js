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
            },
        },
    },

    daisyui: {
        themes: [
            {
                pizza: {
                    "base-100": "#101828",
                    "base-200": "#1c2737",
                    "base-300": "#354052",
                    "primary": "#99e600",
                    "secondary": "#7c85ff",
                    "accent": "#ff8904",
                    "neutral": "#485363",
                    "info": "#00b6d9",
                    "success": "#00ba7b",
                    "warning": "#edaf00",
                    "error": "#fe1c55",
                }
            }
        ]
    },

    plugins: [forms, require('daisyui'),],
};
