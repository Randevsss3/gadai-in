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
                'brand-navy': '#10375C',
                'brand-navy-active': '#1B4977',
                'brand-orange': {
                    DEFAULT: '#EB8317',
                    hover: '#D47413',
                },
                'brand-yellow': '#F3C623',
                canvas: '#F4F6FF',
                surface: '#FFFFFF',
                ink: '#0B192C',
                muted: '#596A80',
                line: '#DDE3F0',
            },
            fontFamily: {
                display: ['"Readex Pro"', ...defaultTheme.fontFamily.sans],
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            boxShadow: {
                card: '0 1px 2px rgba(16, 55, 92, 0.06), 0 12px 32px -20px rgba(16, 55, 92, 0.35)',
                sidebar: '0 24px 60px -30px rgba(11, 25, 44, 0.65)',
            },
            borderRadius: {
                xl: '0.875rem',
                '2xl': '1.125rem',
            },
        },
    },

    plugins: [forms],
};
