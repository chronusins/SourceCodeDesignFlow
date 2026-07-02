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
            colors: {
                hippie: {
                    yellow: '#7c3aed',   // Primary vibrant purple (replaces yellow accent)
                    dark: '#0d0019',     // Deepest dark navy-purple background
                    mid: '#1e0040',      // Mid-tone deep purple
                    panel: '#2d1b69',    // Card/panel purple
                    accent: '#8b5cf6',   // Lighter vibrant purple accent
                    muted: '#c4b5fd',    // Lavender muted text
                    red: '#ef4444',      // Error red
                    green: '#22c55e'     // Success green
                }
            }
        },
    },

    plugins: [forms],
};
