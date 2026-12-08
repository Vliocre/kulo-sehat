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
            fontFamily: {
                sans: ['"Fredoka One"', ...defaultTheme.fontFamily.sans],
                brand: ['"Tilt Warp"', '"Fredoka One"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                helavio: {
                    canvas: '#F4F8F7',
                    surface: '#FFFFFF',
                    tint: '#EDF5F3',
                    teal: '#0B6357',
                    tealDark: '#09544A',
                    ink: '#0F2623',
                    body: '#425C57',
                    muted: '#6E8580',
                    line: '#DCE8E5',
                    amber: '#D97706',
                    amberSoft: '#FFF7E6',
                    amberInk: '#92400E',
                    danger: '#DC2626',
                    dangerSoft: '#FEF2F2',
                    green: '#15803D',
                    greenSoft: '#ECFDF3',
                },
            },
        },
    },

    plugins: [forms],
};
