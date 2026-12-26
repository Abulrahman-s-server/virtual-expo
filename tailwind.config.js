import defaultTheme from 'tailwindcss/defaultTheme';
import colors from 'tailwindcss/colors';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // The site has one designed look, so it never follows the device's dark mode.
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            screens: { short: { raw: '(max-height: 780px)' } },
            fontFamily: {
                sans: ['Hanken Grotesk', 'IBM Plex Sans Arabic', ...defaultTheme.fontFamily.sans],
                display: ['Newsreader', 'IBM Plex Sans Arabic', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                gray: colors.slate,
                // Taken from the expo logo and booth artwork.
                navy: {
                    50: '#f4f7fb', 100: '#e6ecf5', 200: '#c9d5e8', 300: '#9db2d1', 400: '#6b87b2', 500: '#486795',
                    600: '#35507c', 700: '#2a4066', 800: '#1b2c4c', 900: '#12203c', 950: '#0b1730',
                },
                brand: {
                    50: '#eef9fb', 100: '#d5f0f5', 200: '#aee1eb', 300: '#79cbdb', 400: '#3dabc2', 500: '#1590aa',
                    600: '#0d748b', 700: '#0d5e72', 800: '#114d5e', 900: '#13404f', 950: '#072a36',
                },
                gold: { 200: '#f3e2b8', 300: '#ecd193', 400: '#dcb768', 500: '#c79a45', 600: '#a67c31' },
            },
            boxShadow: {
                card: '0 1px 2px rgb(18 32 60 / 0.05), 0 6px 20px -12px rgb(18 32 60 / 0.18)',
                lift: '0 24px 60px -24px rgb(11 23 48 / 0.45)',
            },
        },
    },

    plugins: [forms],
};
