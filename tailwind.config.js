/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
      colors: {
        primary: {
          500: '#4f46e5',
          600: '#4338ca',
        },
        background: '#0f172a',
      },
      animation: {
        'blob': 'blob 10s infinite alternate',
        'spin-slow': 'spin 3s linear infinite',
      },
      keyframes: {
        blob: {
          '0%': { transform: 'translate(0px, 0px) scale(1)' },
          '100%': { transform: 'translate(50px, 50px) scale(1.1)' },
        },
      },
    },
  },
  plugins: [],
}

