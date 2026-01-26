module.exports = {
  darkMode: 'class', // تفعيل الوضع الداكن عبر الكلاس
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/views/**/*.php',
    './app/**/*.php',
    './vendor/filament/**/*.blade.php', // Pour Filament
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#058bb0',
          50: '#e0f7fb',
          100: '#b3e6f3',
          200: '#80d4ec',
          300: '#4dc2e4',
          400: '#26b3dd',
          500: '#058bb0',
          600: '#04779a',
          700: '#03607d',
          800: '#024a60',
          900: '#013344',
        },
      },
    },
  },
  plugins: [],
}