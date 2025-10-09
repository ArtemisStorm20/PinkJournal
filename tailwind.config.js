import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
    ],
    theme: {
        extend: {
            colors: {
                'pink': {
                    50: '#fdf2f8',
                    100: '#fce7f3',
                    200: '#fbcfe8',
                    300: '#f9a8d4',
                    400: '#f472b6',
                    500: '#ec4899',
                    600: '#db2777',
                },
                'pastel': {
                    pink: '#FFD1DC',
                    lavender: '#E6E6FA',
                    mint: '#C5E1A5',
                    peach: '#FFDAB9',
                    blue: '#B0E0E6',
                }
            },
            fontFamily: {
                'aesthetic': ['Quicksand', 'sans-serif'],
                'fancy': ['Pacifico', 'cursive'],
            }
        },
    },
    plugins: [],
}
