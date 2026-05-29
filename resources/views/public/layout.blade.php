<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">


    <title>Baobab Cinéma</title>
    <link rel="shortcut icon" href="{{ asset('images/n.svg') }}" type="image/x-icon">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Anton&family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Manrope:wght@200..800&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Staatliches&family=Ultra&display=swap"
        rel="stylesheet">

    {{-- Tailwind + Breeze --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])


    {{-- Flowbite --}}
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

    <!-- Alpine.js (si pas encore dans ton <head>) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>


</head>

<body class="overflow-x-hidden bg-cinema-grisclair dark:bg-black pt-20">

    <nav class="bg-cinema-accent border-cinema-accent dark:bg-cinema-bleufonce dark:border-cinema-bleufonce fixed w-full top-0 left-0 z-50 shadow-md"> <!-- Ajout de fixed, w-full, top-0, left-0, z-50, shadow-md -->
        <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto px-4 py-2">
            <!-- Logo avec conteneur fixe -->
            <div class="h-16 flex items-center">
                <a href="{{ route('accueil') }}" class="flex items-center">
                    <img src="{{ asset('images/n.svg') }}" alt="Logo Baobab Cinema"
                        class="w-[180px] md:w-[200px] lg:w-[220px] h-auto object-contain mt-4" />
                </a>
            </div>

            <!-- Burger menu mobile -->
            <button data-collapse-toggle="navbar-dropdown" type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                aria-controls="navbar-dropdown" aria-expanded="false">
                <span class="sr-only">Ouvrir mini menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>

            <!-- Menu -->
            <div class="hidden w-full md:block md:w-auto" id="navbar-dropdown">
                <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 rounded-lg bg-cinema-accent md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-cinema-accent dark:bg-cinema-bleufonce md:dark:bg-cinema-bleufonce md:items-center"> <!-- Ajout de md:items-center -->
                    <li>
                        <a href="{{route('accueil')}}"
                            class="block py-2 px-3 text-white rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-400 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Accueil</a>
                    </li>
                    <li>
                        <a href="{{route('public.projections.index')}}"
                            class="block py-2 px-3 text-white rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-400 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Projections</a>
                    </li>
                    <li>
                        <a href="{{route('public.tarifs')}}"
                            class="block py-2 px-3 text-white rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-400 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Tarifs</a>
                    </li>
                    <li>
                        <a href="#"
                            class="block py-2 px-3 text-white rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-400 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Offres</a>
                    </li>

                    <li>
                        <div class="sm:-my-px sm:ms-4 sm:flex">
                            <button id="theme-toggle" type="button"
                                class="text-white dark:text-gray-400 hover:text-blue-400 dark:hover:text-blue-500 focus:outline-none text-lg"> <!-- Ajusté les couleurs et taille -->
                                <i id="theme-icon" class="bi bi-moon-fill"></i>
                            </button>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="">
        @yield('content')
    </main>

    <footer class="bg-cinema-accent dark:bg-cinema-bleufonce shadow mt-10">
        <div class="w-full max-w-screen-xl mx-auto p-4 md:py-8">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <a href="{{ route('accueil') }}" class="flex items-center space-x-3">
                    <img src="{{ asset('images/n.svg') }}" width="200" alt="Logo">
                </a>

                <ul class="flex flex-wrap gap-4 text-sm font-medium text-white dark:text-gray-400">
                    <li><a href="#" class="hover:underline">Tarifs</a></li>
                    <li><a href="#" class="hover:underline">Offres</a></li>
                    <li><a href="#" class="hover:underline">Conditions générales</a></li>
                </ul>
            </div>
            <hr class="my-6 border-gray-500 dark:border-gray-700" />
            <p class="text-center text-sm text-white dark:text-gray-400"><a href="{{ url('/') }}" target="_blank">©</a> 2025 Marie-Grâce Mian. Tous droits
                réservés.</p>
        </div>
    </footer>

</body>

</html>
