/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      textShadow: {
        sm: '0 1px 2px var(--tw-shadow-color)',
        DEFAULT: '0 2px 4px var(--tw-shadow-color)',
        md: '0 3px 6px var(--tw-shadow-color)',
        lg: '0 5px 10px var(--tw-shadow-color)',
      },
    },
  },
  plugins: [
    function ({ addUtilities, theme }) {
        const newUtilities = {
            '.text-shadow-sm': {
                'text-shadow': theme('textShadow.sm', '0 1px 2px rgba(0, 0, 0, 0.4)'),
            },
            '.text-shadow': {
                'text-shadow': theme('textShadow.DEFAULT', '0 2px 4px rgba(0, 0, 0, 0.5)'),
            },
            '.text-shadow-md': {
                'text-shadow': theme('textShadow.md', '0 3px 6px rgba(0, 0, 0, 0.6)'),
            },
            '.text-shadow-lg': {
                'text-shadow': theme('textShadow.lg', '0 5px 10px rgba(0, 0, 0, 0.7)'),
            },
        }
        addUtilities(newUtilities, ['responsive', 'hover']);
    }
  ],
}