/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./assets/**/*.js",
    "./template-parts/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        alabaster: {
          50: '#FAF9F6',
          100: '#F6F4EF',
          200: '#EFECE3',
          DEFAULT: '#F6F4EF',
        },
        jungle: {
          800: '#17241D',
          900: '#111C16',
          950: '#0B130F',
          DEFAULT: '#111C16',
        },
        charcoal: {
          800: '#16201A',
          900: '#0C130F',
          950: '#060B08',
          DEFAULT: '#0C130F',
        },
        champagne: {
          300: '#E5D1A4',
          400: '#D4B36A',
          500: '#C8A45D',
          600: '#B28E46',
          DEFAULT: '#C8A45D',
        },
      },
      fontFamily: {
        serif: ['"Playfair Display"', 'Georgia', 'serif'],
        sans: ['"Montserrat"', '"Inter"', 'system-ui', '-apple-system', 'sans-serif'],
      },
      letterSpacing: {
        'ultra-wide': '0.35em',
      }
    }
  },
  safelist: [
    'opacity-0',
    'opacity-100',
    'pointer-events-none',
    'pointer-events-auto',
    'translate-x-0',
    'translate-x-full',
    '-translate-y-full',
    'translate-y-0',
    'editorial-row-active',
    'editorial-row-dim',
    'bg-[#18281F]',
    'border-[#C8A45D]',
    'bg-[#111B15]',
    'border-[#C8A45D]/20',
    'border-[#C8A45D]/30',
    'border-[#C8A45D]/40',
    'border-[#C8A45D]/50',
    'border-[#C8A45D]/60',
    'border-t-[#C8A45D]',
    'text-[#C8A45D]',
    'text-[#0C130F]',
    'text-[#DFCAA0]',
    'text-[#F6F4EF]',
    'text-white',
    'text-stone-300',
    'text-stone-400',
    'text-stone-500',
    'font-serif',
    'font-sans',
    'scale-100',
    'scale-105',
    'scale-95'
  ],
  plugins: [],
}
