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
        'primary': '#2D3250', // Warna sidebar dari gambar
        'accent': '#424769',
      }
    },
  },
  plugins: [],
}
