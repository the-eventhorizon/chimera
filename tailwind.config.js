/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./node_modules/flowbite/**/*.js",
    ],
    theme: {
        extend: {
            colors: {
                'redshift': {
                    100: '#171717',
                    200: '#e5e5e5',
                    300: '#e3a8c0',
                    400: '#e26b9b',
                    500: '#e12f77',
                    600: '#2f77e1',
                }
            },
            scale: {
                '102': '1.02',
            },
        },
    },
    plugins: [
        require('@tailwindcss/typography'),
        require('@tailwindcss/forms'),
        require('flowbite/plugin'),
        require('daisyui'),
    ],
    daisyui: {
        styled: true,
        themes: ['light'],
        rtl: false,
    },
}
