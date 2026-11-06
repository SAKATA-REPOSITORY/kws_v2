import forms from '@tailwindcss/forms';
import defaultTheme from 'tailwindcss/defaultTheme';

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
                kws: {
                    green: '#1B4D20',
                    'green-dark': '#123616',
                    'green-deep': '#0c260f',
                    'green-light': '#2c6b33',
                    gold: '#F5B800',
                    'gold-hover': '#e0a600',
                    'gold-light': '#fff8e1',
                    red: '#C81E24',
                    'red-dark': '#a8161b',
                    'red-light': '#fee2e2',
                    neutral: '#F8FAF7',
                    pale: '#EEF3EE',
                },
            },
        },
    },

    plugins: [forms],
};
