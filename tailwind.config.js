import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'bg-base': 'var(--bg-base)',
                'bg-glass': 'var(--bg-glass)',
                'bg-glass-hover': 'var(--bg-glass-hover)',
                'border-glass': 'var(--border-glass)',
                'accent-primary': 'var(--accent-primary)',
                'accent-secondary': 'var(--accent-secondary)',
                'accent-danger': 'var(--accent-danger)',
                'accent-success': 'var(--accent-success)',
                'text-primary': 'var(--text-primary)',
                'text-muted': 'var(--text-muted)',
            },
            boxShadow: {
                'glass': 'var(--shadow-glass)',
            },
            borderRadius: {
                'card': 'var(--radius-card)',
                'btn': 'var(--radius-btn)',
            },
        },
    },

    plugins: [forms],
};
