import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('theme-toggle');
    const icon = document.getElementById('theme-icon');
    const root = document.documentElement;

    // Initialiser selon le localStorage
    if (localStorage.getItem('theme') === 'dark') {
        root.classList.add('dark');
        icon.className = 'bi bi-sun-fill';
    }

    toggle.addEventListener('click', () => {
        if (root.classList.contains('dark')) {
            root.classList.remove('dark');
            icon.className = 'bi bi-moon-fill';
            localStorage.setItem('theme', 'light');
        } else {
            root.classList.add('dark');
            icon.className = 'bi bi-sun-fill';
            localStorage.setItem('theme', 'dark');
        }
    });
});





