// tailwind.config.js
import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: ["./resources/**/*.blade.php", "./resources/**/*.js", "./resources/**/*.vue", "./resources/**/*.ts",],
    darkMode: 'class',
    theme: {
        extend: {
// In tailwind.config.js, inside theme.extend
// In tailwind.config.js, inside theme.extend

            colors: {
                gray: {
                    50: '#fafafa',
                    100: '#f4f4f5',
                    200: '#e4e4e7',
                    300: '#d4d4d8',
                    400: '#a1a1aa',
                    500: '#71717a',
                    600: '#52525b',
                    700: '#3f3f46',
                    800: '#27272a',
                    900: '#18181b',
                },
                primary: {
                    50: '#f5f3ff',
                    100: '#ede9fe',
                    200: '#ddd6fe',
                    300: '#c4b5fd',
                    400: '#a78bfa',
                    500: '#8b5cf6',
                    600: '#7c3aed',
                    700: '#6d28d9',
                    800: '#5b21b6',
                    900: '#4c1d95',
                }, 'light-bg': '#f5f3ff', 'light-component-bg': '#f1eefe',

                'dark-bg': '#18181b', 'dark-component-bg': '#27272a',
            }, fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans], mono: ['Fira Code', 'monospace'],
            }, typography: ({theme}) => ({
                DEFAULT: { // Light Mode Prose
                    css: {
                        '--tw-prose-body': theme('colors.gray[700]'),
                        '--tw-prose-headings': theme('colors.gray[800]'),
                        '--tw-prose-links': theme('colors.primary[600]'),
                        '--tw-prose-bold': theme('colors.gray[800]'),
                        '--tw-prose-pre-bg': theme('colors.gray[100]'),
                        '--tw-prose-pre-code': theme('colors.gray[700]'),
                        'h1': {
                            fontFamily: theme('fontFamily.mono'), fontWeight: '800',
                        },
                    },
                }, invert: { // Dark Mode Prose
                    css: {
                        '--tw-prose-body': theme('colors.gray[300]'),
                        '--tw-prose-headings': theme('colors.gray[100]'),
                        '--tw-prose-links': theme('colors.primary[400]'),
                        '--tw-prose-pre-bg': theme('colors.gray[900]'),
                        '--tw-prose-pre-code': theme('colors.gray[300]'),
                    },
                },
            }),
        },
    },
    plugins: [require('@tailwindcss/forms'), require('@tailwindcss/typography'),],
};