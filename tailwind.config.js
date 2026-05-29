import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: "class",
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
                cinzel: ["Cinzel", "serif"],
                libre: ["Libre Baskerville", "serif"],
                dmserif: ["DM Sans", "serif"],
                bebas: ["Bebas Neue", "cursive"],
                raleway: ["Raleway", "sans-serif"],
                fira: ["Fira Sans", "sans-serif"],
            },

            colors: {
                cinema: {
                  bleufonce: '#0A0F2C',
                  grisclair: '#F9F9F9',
                  accent: '#17286D',
                  glacier: '#3A6EA5',
                  bleuclas: '#2D3E50',
                  projecteur: '#1C1F4A',
                  bleuciel: '#A8C0E0',
                  bleugris: '#DDE6F0'
                },
              },
        },
    },

    plugins: [forms],
};
