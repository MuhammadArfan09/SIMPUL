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
            sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
        },
            colors: {
                tinta: '#17211D',
                kertas: '#F7F6F2',
                hijau: '#1F5C46',
                bata: '#E4572E',
                abu: '#5C6660',
                garis: '#DDDCD3',
            },
        },
    },

    plugins: [forms],
};
