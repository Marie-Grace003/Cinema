<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baobab Cinéma</title>
    <link rel="shortcut icon" href="{{ asset('images/n.svg') }}" type="image/x-icon">

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Fira+Sans:wght@400;500&display=swap"
        rel="stylesheet">

    {{-- Tailwind + Breeze --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])


    {{-- Flowbite --}}
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</head>

<body class="bg-white dark:bg-gray-950 text-black dark:text-white overflow-x-hidden">

    {{-- Header --}}
    <header class="bg-slate-800 dark:bg-black fixed w-full z-20 top-0 left-0 shadow">
        <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
            {{-- Logo --}}
            <a href="{{ route('accueil') }}" class="flex items-center space-x-3">
                <img src="{{ asset('images/n.svg') }}" width="150" alt="Logo">
            </a>

            {{-- Burger menu (mobile) --}}
            <button data-collapse-toggle="navbar" type="button"
                class="inline-flex items-center p-2 ml-3 text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
                aria-controls="navbar" aria-expanded="false">
                <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>

            {{-- Navbar menu --}}
            <div class="hidden w-full md:flex md:w-auto items-center justify-between" id="navbar">
                <nav
                    class="flex flex-col md:flex-row md:space-x-8 mt-4 md:mt-0 text-white dark:text-white font-medium">
                    <a href="{{ url('/accueil') }}" class="block py-2 px-4 hover:text-sky-600">Accueil</a>
                    <a href="#" class="block py-2 px-4 hover:text-sky-600">Films</a>
                    <a href="#" class="block py-2 px-4 hover:text-sky-600">Catégories</a>
                    <a href="#" class="block py-2 px-4 hover:text-sky-600">À propos</a>
                </nav>
            </div>

            {{-- Recherche + Thème --}}
            <div class="hidden md:flex items-center gap-4">
                <form {{-- action="{{ route('films.search') }}" --}} method="GET" class="hidden md:block">
                    <input type="text" name="q" placeholder="Rechercher un film..."
                        class="px-4 py-2 rounded-full border border-gray-300 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </form>

                {{-- Bouton thème --}}
                <button id="theme-toggle" type="button"
                    class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                    </svg>
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                            fill-rule="evenodd" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        </div>
    </header>


    {{-- Contenu principal --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-slate-800 dark:bg-black shadow mt-10">
        <div class="w-full max-w-screen-xl mx-auto p-4 md:py-8">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <a href="{{ route('accueil') }}" class="flex items-center space-x-3">
                    <img src="{{ asset('images/n.svg') }}" width="200" alt="Logo">
                </a>
                <ul class="flex flex-wrap gap-4 text-sm font-medium text-white dark:text-gray-400">
                    <li><a href="#" class="hover:underline">À propos</a></li>
                    <li><a href="#" class="hover:underline">Contact</a></li>
                    <li><a href="#" class="hover:underline">Mentions légales</a></li>
                </ul>
            </div>
            <hr class="my-6 border-gray-500 dark:border-gray-700" />
            <p class="text-center text-sm text-white dark:text-gray-400"><a href="{{ url('/') }}" target="_blank">©</a> 2024 Marie-Grâce Mian. Tous droits
                réservés.</p>
        </div>
    </footer>



    {{-- Script Dark Mode --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggleBtn = document.getElementById('theme-toggle');
            const darkIcon = document.getElementById('theme-toggle-dark-icon');
            const lightIcon = document.getElementById('theme-toggle-light-icon');

            if (localStorage.getItem('theme') === 'dark' ||
                (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                darkIcon.classList.remove('hidden');
            } else {
                lightIcon.classList.remove('hidden');
            }

            themeToggleBtn.addEventListener('click', () => {
                darkIcon.classList.toggle('hidden');
                lightIcon.classList.toggle('hidden');

                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
            });
        });
    </script>

</body>

</html>
