import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    safelist: [
        'hover:bg-red-500',
    ],

    theme: {
        extend: {
            colors: {
                primary: {
                    50: '#f0f7fe',
                    100: '#dce8fa',
                    200: '#b9d2f5',
                    300: '#7fb3ed',
                    400: '#4d8fe0',
                    500: '#084c7f',
                    600: '#083d63',
                    700: '#052f4b',
                    800: '#032033',
                    900: '#011220',
                    950: '#040b17',
                },
                secondary: {
                    50: '#ecfeff',
                    100: '#cffafe',
                    200: '#a5f3fc',
                    300: '#67e8f9',
                    400: '#22d3ee',
                    500: '#06b6d4',
                    600: '#0891b2',
                    700: '#0e7490',
                    800: '#155e75',
                    900: '#164e63',
                },
                accent: {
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
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                arabic: ['Tajawal', 'Noto Kufi Arabic', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                'glass': '0 8px 32px rgba(0, 0, 0, 0.08)',
                'glass-lg': '0 16px 48px rgba(0, 0, 0, 0.12)',
                'glow': '0 0 20px rgba(10, 75, 122, 0.3)',
                'glow-secondary': '0 0 20px rgba(6, 182, 212, 0.3)',
                'glow-accent': '0 0 20px rgba(245, 158, 11, 0.3)',
            },
            backdropBlur: {
                xxs: '2px',
                '4xl': '64px',
            },
        },
    },

    plugins: [forms],
};
