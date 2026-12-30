import colors from 'tailwindcss/colors';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/views/**/*.blade.php'],

    theme: {
        extend: {
            colors: {
                brand: colors.blue,
                ink: '#101d3a',
            },
            fontFamily: {
                sans: ['system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'sans-serif'],
            },
        },
    },

    plugins: [forms],
};
