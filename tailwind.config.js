import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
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
                glass: {
                    bg: 'var(--glass-bg)',
                    border: 'var(--glass-border)',
                },
                dark: {
                    bg: 'var(--dark-bg-primary)',
                    surface: 'var(--dark-surface)',
                    border: 'var(--dark-border)',
                }
            },
            backgroundImage: {
                'gradient-primary': 'var(--gradient-primary)',
                'gradient-secondary': 'var(--gradient-secondary)',
            },
            backdropBlur: {
                glass: '10px',
            }
        },
    },

    plugins: [forms],
};
