/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.{vue,js,jsx,html,blade.php}',
  ],
  theme: {
    extend: {
      colors: {
        primary: '#3b82f6',
        secondary: '#10b981',
      }
    },
  },
  plugins: [],
}
