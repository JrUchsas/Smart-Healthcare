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
                sans: ['Instrument Sans', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                clinical: {
                    bg: '#f7f6f3',
                    surface: '#ffffff',
                    raised: '#f0eee9',
                    ink: '#18181b',
                    secondary: '#52525b',
                    muted: '#71717a',
                    teal: '#0f766e',
                    'teal-dark': '#115e59',
                },
            },
        },
    },

    plugins: [forms],
};
