/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.php",
    "./app/**/*.php",
  ],
  safelist: [
    "bg-indigo-100", "text-indigo-700",
    "bg-emerald-100", "text-emerald-700",
    "bg-amber-100", "text-amber-700",
    "bg-rose-100", "text-rose-700",
    "bg-sky-100", "text-sky-700",
    "bg-violet-100", "text-violet-700",
    "bg-teal-100", "text-teal-700",
    "bg-orange-100", "text-orange-700",
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          50: "#eef2ff",
          100: "#e0e7ff",
          200: "#c7d2fe",
          300: "#a5b4fc",
          400: "#818cf8",
          500: "#6366f1",
          600: "#4f46e5",
          700: "#4338ca",
          800: "#3730a3",
          900: "#312e81",
        },
      },
      boxShadow: {
        card: "0 1px 2px 0 rgba(15, 23, 42, 0.04), 0 8px 24px -12px rgba(15, 23, 42, 0.12)",
      },
      fontFamily: {
        sans: ["ui-sans-serif", "system-ui", "-apple-system", "Segoe UI", "Roboto", "Arial", "sans-serif"],
      },
    },
  },
  plugins: [],
};
