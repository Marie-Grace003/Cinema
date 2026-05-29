@extends ('public.layout')

@section('content')
    @vite('resources/js/carousel.js')


    <div x-data="{ open: false, videoUrl: '' }" class="relative w-full">

        <!-- Carousel -->
        <div class="w-full overflow-hidden relative">
            <div id="carouselInner" class="flex transition-transform duration-700 ease-in-out">

                <!-- Slide 1 -->
                <div class="w-full flex-shrink-0 relative h-[60vh] md:h-[70vh] lg:h-[75vh] bg-cover bg-[center_top_20%]"
                    style="background-image: url('https://image.tmdb.org/t/p/original/8UlWHLMpgZm9bx6QYh0NFoq67TZ.jpg');">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/30 flex items-center px-20 text-white">
                        <div>
                            <h1 class="text-5xl font-bold mb-4 tracking-tight uppercase" style="font-family: 'Anton'">Wonder
                                Woman 1984
                            </h1>
                            <p class="mb-6 text-lg max-w-xl">Diana Prince revient pour combattre un nouvel ennemi, le
                                tout dans les années 80.
                            </p>

                            {{--  <button
                                @click="videoUrl = 'https://www.youtube.com/embed/sfM7_JLk-84?autoplay=1'; open = true"
                                class="bg-white dark:bg-cinema-grisclair text-blue-500 dark:text-cinema-accent px-6 py-3 text-lg rounded transition duration-300 ease-out hover:scale-105 hover:shadow-md">
                                <i class="bi bi-play-circle-fill">Voir la bande-annonce</i>
                            </button>

                            <a href="">
                                <button class="bg-blue-500 dark:bg-cinema-accent px-6 py-3 mx-2 text-lg rounded transition duration-300 ease-out hover:scale-105 hover:shadow-md">
                                    <i class="bi bi-ticket-detailed-fill"> Réserver</i>
                                </button>
                            </a> --}}

                            <div class="flex flex-col sm:flex-row gap-4 sm:gap-2">
                                <button
                                    @click="videoUrl = 'https://www.youtube.com/embed/sfM7_JLk-84?autoplay=1'; open = true"
                                    class="bg-white dark:bg-cinema-grisclair text-blue-500 dark:text-cinema-accent px-6 py-3 text-lg rounded transition duration-300 ease-out hover:scale-105 hover:shadow-md">
                                    <i class="bi bi-play-circle-fill"> Voir la bande-annonce</i>
                                </button>

                                <a href="">
                                    <button
                                        class="bg-blue-500 dark:bg-cinema-accent px-6 py-3 text-lg rounded transition duration-300 ease-out hover:scale-105 hover:shadow-md">
                                        <i class="bi bi-ticket-detailed-fill"> Réserver</i>
                                    </button>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="w-full flex-shrink-0 relative h-[60vh] md:h-[70vh] lg:h-[75vh] bg-cover bg-[center_top_20%]"
                    style="background-image: url('https://image.tmdb.org/t/p/original/qAZ0pzat24kLdO3o8ejmbLxyOac.jpg');">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/30 flex items-center px-20 text-white">
                        <div>
                            <h1 class="text-5xl font-bold mb-4 tracking-tight uppercase" style="font-family: 'Anton'">Black
                                Widow</h1>
                            <p class="mb-6 text-lg max-w-xl">Natasha Romanoff fait face à son passé dans une aventure
                                entre deux grandes guerres Avengers.
                            </p>

                            <div class="flex flex-col sm:flex-row gap-4 sm:gap-2">
                                <button
                                    @click="videoUrl = 'https://www.youtube.com/embed/sfM7_JLk-84?autoplay=1'; open = true"
                                    class="bg-white dark:bg-cinema-grisclair text-blue-500 dark:text-cinema-accent px-6 py-3 text-lg rounded transition duration-300 ease-out hover:scale-105 hover:shadow-md">
                                    <i class="bi bi-play-circle-fill"> Voir la bande-annonce</i>
                                </button>

                                <a href="">
                                    <button
                                        class="bg-blue-500 dark:bg-cinema-accent px-6 py-3 text-lg rounded transition duration-300 ease-out hover:scale-105 hover:shadow-md">
                                        <i class="bi bi-ticket-detailed-fill"> Réserver</i>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="w-full flex-shrink-0 relative h-[60vh] md:h-[70vh] lg:h-[75vh] bg-cover bg-[center_top_20%]"
                    style="background-image: url('https://preview.redd.it/3417e92mvz441.jpg?width=1080&crop=smart&auto=webp&s=2f347dff86b0ff86ec5bf433fefd83eb8076b3fa');">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/30 flex items-center px-20 text-white">
                        <div>
                            <h1 class="text-5xl tracking-tight uppercase mb-4" style="font-family: 'Anton'">Avengers:
                                Endgame
                            </h1>
                            <p class="mb-6 text-lg max-w-xl">Les Avengers restants unissent leurs forces pour annuler le
                                claquement de doigts de Thanos.
                            </p>

                            <div class="flex flex-col sm:flex-row gap-4 sm:gap-2">
                                <button
                                    @click="videoUrl = 'https://www.youtube.com/embed/sfM7_JLk-84?autoplay=1'; open = true"
                                    class="bg-white dark:bg-cinema-grisclair text-blue-500 dark:text-cinema-accent px-6 py-3 text-lg rounded transition duration-300 ease-out hover:scale-105 hover:shadow-md">
                                    <i class="bi bi-play-circle-fill"> Voir la bande-annonce</i>
                                </button>

                                <a href="">
                                    <button
                                        class="bg-blue-500 dark:bg-cinema-accent px-6 py-3 text-lg rounded transition duration-300 ease-out hover:scale-105 hover:shadow-md">
                                        <i class="bi bi-ticket-detailed-fill"> Réserver</i>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Boutons Précédent / Suivant -->
            <button id="prevBtn"
                class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black/50 text-white p-3 rounded-full hover:bg-black/70 z-10">
                < </button>

                    <button id="nextBtn"
                        class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black/50 text-white p-3 rounded-full hover:bg-black/70 z-10">
                        >
                    </button>

        </div>

        <!-- Modal Bande-annonce -->
        <div x-show="open" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-90">
            <div class="relative w-full max-w-4xl aspect-video">
                <template x-if="videoUrl">
                    <iframe :src="videoUrl" class="w-full h-full" frameborder="0" allow="autoplay; encrypted-media"
                        allowfullscreen></iframe>
                </template>
                <button @click="open = false; videoUrl = ''"
                    class="absolute top-2 right-2 text-white text-2xl bg-red-600 hover:bg-red-700 px-3 py-1 rounded">
                    ✕
                </button>
            </div>
        </div>
    </div>

    <header class="container mx-auto px-4 py-8 mt-6">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-4 md:mb-0">FILMS À L'AFFICHE</h1>


            <div class="w-full md:w-auto">
                <div class="relative">
                    <input type="text" placeholder="Rechercher un film..."
                        class="w-full md:w-64 px-4 py-2 bg-white dark:bg-gray-800 dark:text-white border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400">
                    <button
                        class="absolute right-3 top-2.5 text-gray-500 dark:text-gray-400 hover:text-blue-500 dark:hover:text-blue-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="h-1 bg-blue-500 dark:bg-blue-600 w-32 mb-8"></div>

    </header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4 pb-12">
        @foreach ($films as $film)
            <div class="relative group overflow-hidden rounded-lg shadow-lg hadow-lg w-64 h-96 mx-auto">
                <img src="{{ $film->affiche }}" alt="{{ $film->titre }}"
                    class="w-full h-full object-cover transition-transform duration-300 ease-out group-hover:scale-105">

                <!-- Overlay -->
                <div
                    class="absolute inset-0 bg-black bg-opacity-70 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 ease-out p-4 flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl font-bold uppercase">{{ $film->titre }}</h2>
                        <p class="text-sm mt-2">Durée : {{ $film->duree }}</p>
                        <p class="text-sm mt-2">Projections :</p>
                        <ul class="text-sm list-disc list-inside mt-2">
                            @foreach ($film->projections as $projection)
                                <li>
                                    {{ \Carbon\Carbon::parse($projection->date_projection . ' ' . $projection->heure_projection)->format('d/m/Y H:i') }}
                                    — <span class="italic text-gray-300">Salle : {{ $projection->salle->nom }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <a href="{{ route('showFilm', $film->id) }}"
                        class="bg-blue-900 text-white py-2 px-4 rounded mt-4 text-center font-bold">
                        Infos & Réservations
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <header class="container mx-auto px-4 py-8 mt-20 border-t border-gray-300 dark:border-gray-800">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-4 md:mb-0 uppercase">Prochainement
            </h1>
        </div>

        <div class="h-1 bg-blue-500 dark:bg-blue-600 w-32 mb-8"></div>

    </header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4 pb-12">
        @foreach ($filmsAvenir as $filmAvenir)
            <div class="relative group overflow-hidden rounded-lg shadow-lg w-64 h-96 mx-auto">
                <img src="{{ $filmAvenir->affiche }}" alt="{{ $filmAvenir->titre }}"
                    class="w-full h-full object-cover transition-transform duration-300 ease-out group-hover:scale-105">

                <!-- Overlay -->
                <div
                    class="absolute inset-0 bg-black bg-opacity-70 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 ease-out p-4 flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl font-bold uppercase">{{ $filmAvenir->titre }}</h2>
                    </div>
                    <div class="bg-blue-900 text-white py-2 px-4 rounded mt-4 text-center font-bold">
                        <i class="bi bi-calendar-plus"> {{ $filmAvenir->date_sortie }} </i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>


    <header class="container mx-auto px-4 py-8 mt-20 border-t border-gray-300 dark:border-gray-800">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-4 md:mb-0 uppercase">
                meilleures
                visionnages
            </h1>
        </div>

        <div class="h-1 bg-blue-500 dark:bg-blue-600 w-32 mb-8"></div>

    </header>

    {{-- <div class="relative w-full flex justify-center items-center mt-10 perspective-3d">
        <div id="carousel3D" class="relative w-[300px] h-[300px] md:w-[400px] md:h-[400px] lg:w-[500px] lg:h-[500px] preserve-3d">
            <div id="spinner" class="absolute w-full h-full transform-style-preserve-3d">
                <img src="https://image.tmdb.org/t/p/original/8UlWHLMpgZm9bx6QYh0NFoq67TZ.jpg" class="absolute w-24 h-36 object-cover rounded-md shadow-lg" />
                <img src="https://image.tmdb.org/t/p/original/qAZ0pzat24kLdO3o8ejmbLxyOac.jpg" class="absolute w-24 h-36 object-cover rounded-md shadow-lg" />
                <img src="https://preview.redd.it/3417e92mvz441.jpg?width=1080&crop=smart&auto=webp&s=2f347dff86b0ff86ec5bf433fefd83eb8076b3fa" class="absolute w-24 h-36 object-cover rounded-md shadow-lg" />
                <!-- Ajoute encore d'autres ici -->
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const spinner = document.getElementById('spinner');
            const imgs = spinner.querySelectorAll('img');
            const total = imgs.length;
            const radius = 300; // Distance du centre
            const autoRotateSpeed = 0.2; // Vitesse de rotation automatique

            let currAngle = 0;

            // Initialiser la position circulaire
            imgs.forEach((img, idx) => {
                const angle = (idx * 360 / total);
                img.style.transform = `rotateY(${angle}deg) translateZ(${radius}px)`;
                img.style.transformOrigin = `50% 50% ${-radius}px`;
                img.style.top = '50%';
                img.style.left = '50%';
                img.style.transformStyle = 'preserve-3d';
            });

            function animate() {
                currAngle += autoRotateSpeed;
                spinner.style.transform = `rotateY(${currAngle}deg)`;
                requestAnimationFrame(animate);
            }
            animate();
        });
    </script>

    <style>
        .perspective-3d {
            perspective: 1000px;
        }
        .preserve-3d {
            transform-style: preserve-3d;
        }
        .transform-style-preserve-3d {
            transform-style: preserve-3d;
        }
    </style> --}}

    <div class="carousel-container">
        <div class="carousel">
            <div class="carousel__face"></div>
            <div class="carousel__face"></div>
            <div class="carousel__face"></div>
            <div class="carousel__face"></div>
            <div class="carousel__face"></div>
            <div class="carousel__face"></div>
            <div class="carousel__face"></div>
            <div class="carousel__face"></div>
            <div class="carousel__face"></div>
        </div>
    </div>

    <style>
        .carousel-container {
            position: relative;
            width: 100%;
            max-width: 320px;
            height: 400px;
            margin: 100px auto 50px auto;
            perspective: 1000px;
            overflow: visible;
        }

        .carousel {
            position: absolute;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            animation: rotate360 60s infinite forwards linear;
        }

        .carousel__face {
            position: absolute;
            width: 280px;
            height: 180px;
            top: 20px;
            left: 50%;
            transform-origin: center;
            margin-left: -140px;
            background-color: #333;
            background-size: cover;
            background-position: center;
            box-shadow: inset 0 0 0 2000px rgba(0, 0, 0, 0.5);
            display: flex;
            border-radius: 5px;
            overflow: hidden;
        }


        :root {
            --carousel-radius: 430px;
            --carousel-items: 9;
        }


        .carousel__face:nth-child(1) {
            background-image: url("https://asset.kompas.com/crops/8c1Xe4X3aPN6dbpcRj1j10HZLX4=/0x117:1080x837/1200x800/data/photo/2023/05/25/646ef206b4687.jpg");
            transform: rotateY(calc(0deg)) translateZ(var(--carousel-radius));
        }

        .carousel__face:nth-child(2) {
            background-image: url("https://www.d-box.com/hs-fs/hubfs/Theatrical/Dune2.jpg?length=800&name=Dune2.jpg");
            transform: rotateY(calc(360deg / var(--carousel-items) * 1)) translateZ(var(--carousel-radius));
        }

        .carousel__face:nth-child(3) {
            background-image: url("https://bullesdeculture.com/bdc-content/uploads/2024/01/mission-impossible-dead-reckoning-partie-1-affiche.jpg");
            transform: rotateY(calc(360deg / var(--carousel-items) * 2)) translateZ(var(--carousel-radius));
        }

        .carousel__face:nth-child(4) {
            background-image: url("https://www.abystyle.com/img/c/m/593_S_Wicked.jpg");
            transform: rotateY(calc(360deg / var(--carousel-items) * 3)) translateZ(var(--carousel-radius));
        }

        .carousel__face:nth-child(5) {
            background-image: url("https://magazine.culturius.com/wp-content/uploads/2023/07/image-12.png");
            transform: rotateY(calc(360deg / var(--carousel-items) * 4)) translateZ(var(--carousel-radius));
        }

        .carousel__face:nth-child(6) {
            background-image: url("https://prod-ripcut-delivery.disney-plus.net/v1/variant/disney/2A299DC4A2890F12035F2DFD5E483D1A178FD2A7CFB9559C1A378DEB555C89E9/scale?width=506&aspectRatio=2.00&format=webp");
            transform: rotateY(calc(360deg / var(--carousel-items) * 5)) translateZ(var(--carousel-radius));
        }

        .carousel__face:nth-child(7) {
            background-image: url("https://musicart.xboxlive.com/7/86376600-0000-0000-0000-000000000002/504/image.jpg");
            transform: rotateY(calc(360deg / var(--carousel-items) * 6)) translateZ(var(--carousel-radius));
        }

        .carousel__face:nth-child(8) {
            background-image: url("https://www.disneyphile.fr/wp-content/uploads/2023/05/affiche-spider-man-across-the-spider-verse-janvier-scaled.jpg");
            transform: rotateY(calc(360deg / var(--carousel-items) * 7)) translateZ(var(--carousel-radius));
        }

        .carousel__face:nth-child(9) {
            background-image: url("https://ntvb.tmsimg.com/assets/p12028834_v_h8_al.jpg?w=960&h=540");
            transform: rotateY(calc(360deg / var(--carousel-items) * 8)) translateZ(var(--carousel-radius));
        }



        /* Grands tablettes */
        @media (max-width: 1024px) {
            :root {
                --carousel-radius: 350px;
            }

            .carousel-container {
                height: 350px;
                margin-bottom: 180px;
            }

            .carousel__face {
                width: 260px;
                height: 160px;
                margin-left: -130px;
            }
        }

        /* iPad et iPad Mini */
        @media (max-width: 768px) {
            :root {
                --carousel-radius: 230px;
            }

            .carousel-container {
                height: 300px;
                margin-top: 30px;
                margin-bottom: 200px;
                perspective: 800px;
            }

            .carousel__face {
                width: 220px;
                height: 140px;
                margin-left: -110px;
            }
        }

        /* Mobiles */
        @media (max-width: 480px) {
            :root {
                --carousel-radius: 180px;
            }

            .carousel-container {
                height: 260px;
                perspective: 700px;
                margin-bottom: 100px;
            }

            .carousel__face {
                width: 200px;
                height: 125px;
                margin-left: -100px;
            }
        }

        /* Très petits écrans */
        @media (max-width: 360px) {
            :root {
                --carousel-radius: 150px;
            }

            .carousel-container {
                height: 240px;
                perspective: 600px;
                margin-bottom: 240px;
            }

            .carousel__face {
                width: 180px;
                height: 110px;
                margin-left: -90px;
            }
        }

        @keyframes rotate360 {
            from {
                transform: rotateY(0deg);
            }
            to {
                transform: rotateY(-360deg);
            }
        }
    </style>




@endsection
