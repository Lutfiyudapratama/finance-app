/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        neutral: {
          primary: {
            soft: '#f3f4f6', // gray-100
          },
          tertiary: '#d1d5db', // gray-300
        },
        fg: {
          brand: '#2563eb', // blue-600
        },
        body: '#374151', // gray-700
        heading: '#111827', // gray-900
      },
    },
  },
  plugins: [],
}