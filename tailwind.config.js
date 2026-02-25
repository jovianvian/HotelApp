import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                sans: ['Outfit', 'Figtree', ...defaultTheme.fontFamily.sans],
                outfit: ['Outfit', 'sans-serif'],
            },
            colors: {
                current: 'currentColor',
                transparent: 'transparent',
                white: '#FFFFFF',
                black: '#101828',
                'black-2': '#0c111d',
                body: '#475467',
                bodydark: '#98a2b3',
                bodydark1: '#d0d5dd',
                bodydark2: '#e4e7ec',
                primary: '#465fff',
                'primary-hover': '#3641f5',
                secondary: '#80CAEE',
                stroke: '#e4e7ec',
                gray: '#f2f4f7',
                graydark: '#344054',
                'gray-2': '#f9fafb',
                'gray-3': '#fcfcfd',
                whiten: '#f9fafb',
                whiter: '#ffffff',
                boxdark: '#1d2939',
                'boxdark-2': '#1a2231',
                strokedark: '#344054',
                'form-strokedark': '#344054',
                'form-input': '#1d2939',
                'meta-1': '#f04438',
                'meta-2': '#e4e7ec',
                'meta-3': '#12b76a',
                'meta-4': '#344054',
                'meta-5': '#0ba5ec',
                'meta-6': '#f79009',
                'meta-7': '#d92d20',
                'meta-8': '#dc6803',
                'meta-9': '#d0d5dd',
                success: '#12b76a',
                danger: '#f04438',
                warning: '#f79009',
            },
        },
    },

    plugins: [forms],
};
