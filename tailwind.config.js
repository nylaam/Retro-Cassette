import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                ink: '#292c27',
                teal: '#28645d',
                muted: '#5f6258',
                paper: '#fffcf5',
                line: '#d5cdbb',
                soft: '#eae3d2',
                dark: '#243c32',
                lcd: '#d6e1b2',
                purple: '#82719b',
                gold: '#d4a440',
                cream: '#f6f0e3',
                coral: '#ce543d',
                error: '#ab382b',
            },
            maxWidth: {
                page: '1440px',
            },
            fontFamily: {
                mono: ['"Space Mono"', ...defaultTheme.fontFamily.mono],
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                hand: ['Caveat', 'cursive'],
            },
        },
    },

    plugins: [forms],
};
