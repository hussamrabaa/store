import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Models/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                brand: {
                    50: '#fffbeb',
                    100: '#fef3c7',
                    200: '#fde68a',
                    300: '#fcd34d',
                    400: '#fbbf24',
                    500: '#f59e0b',
                    600: '#d97706',
                    700: '#b45309',
                    800: '#92400e',
                    900: '#78350f',
                    950: '#451a03',
                },
                // Warm charcoal surfaces for the storefront dark theme.
                coal: {
                    50: '#faf7f2',
                    100: '#f2ede4',
                    200: '#e7e0d5',
                    300: '#d8cfc1',
                    400: '#ada192',
                    500: '#8c8173',
                    600: '#5a5045',
                    700: '#352d25',
                    800: '#241e18',
                    900: '#1a1612',
                    950: '#12100d',
                },
                // Calm champagne accents for the storefront dark theme.
                champagne: {
                    100: '#f6ebd5',
                    200: '#f1ddb0',
                    300: '#e9d2a0',
                    400: '#e2c48d',
                    500: '#cbae74',
                    600: '#a98a50',
                    700: '#8a6e3d',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
