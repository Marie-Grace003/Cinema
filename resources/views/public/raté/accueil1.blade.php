@extends ('public.layout')



@section('content')
@vite(['resources/css/style.css', 'resources/js/carousel.js'])
    <!-- Carrousel -->
    {{-- <div class="relative w-full max-w-[100vw] overflow-hidden mt-20" style="height: 80vh;">
        <!-- Slides container -->
        <div id="carousel" class="flex transition-transform duration-500 ease-in-out w-full h-[600px]">

            <!-- Slide 1 -->
            <div class="min-w-full h-full bg-cover bg-center flex items-center justify-center text-white text-4xl"
                style="background-image: url('{{ asset('images/v.jpg') }}')">

            </div>

            <!-- Slide 2 -->
            <div class="min-w-full h-full bg-cover bg-center flex items-center justify-center text-white text-4xl"
                style="background-image: url('{{ asset('images/venom-bg.jpg') }}')">
            </div>

            <!-- Slide 3 -->
            <div class="min-w-full h-full bg-cover bg-center flex items-center justify-center text-white text-3xl"
                style="background-image: url('{{ asset('images/venom-bg.jpg') }}')">

                <div class="rounded-xl">
                    <button onclick="document.getElementById('trailerModal').classList.remove('hidden')"
                        class="flex items-center space-x-2">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-sky-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M6 4l10 6-10 6V4z" />
                            </svg>
                        </div>
                        <span>Voir Bande-annonce</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Trailer -->
        <div id="trailerModal" class="fixed inset-0 bg-black bg-opacity-80 z-50 flex justify-center items-center hidden">
            <div class="relative w-full max-w-4xl">
                <iframe class="w-full h-96 rounded-lg" src="https://www.youtube.com/embed/u9Mv98Gr5pY" title="Venom Trailer"
                    frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                <button onclick="document.getElementById('trailerModal').classList.add('hidden')"
                    class="absolute top-2 right-2 text-white text-xl">&times;</button>
            </div>
        </div>

        <!-- Navigation buttons -->
        <button id="prev"
            class="absolute top-1/2 left-4 -translate-y-1/2 text-white text-4xl z-10 bg-black/50 rounded-full p-2 hover:bg-black">
            &#10094;
        </button>
        <button id="next"
            class="absolute top-1/2 right-4 -translate-y-1/2 text-white text-4xl z-10 bg-black/50 rounded-full p-2 hover:bg-black">
            &#10095;
        </button>
    </div> --}}

    <!-- carousel -->
    <div class="carousel ">
        <!-- list item -->
        <div class="list">
            <div class="item">
                <img src="{{asset('images/v.jpg')}}">
                <div class="content">

                    <div class="title">VENOM</div>

                    <div class="buttons">
                        <button>RESERVER</button>
                        <button onclick="document.getElementById('trailerModal').classList.remove('hidden')"><i class="bi bi-camera-reels"></i>VOIR BD</button>
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="{{asset('images/ab.webp')}}">
                <div class="content">

                    <div class="title text-orange-700">LE RETOUR DU GENDARME DE ABOBO</div>

                    <div class="buttons">
                        <button>RESERVER</button>
                        <button style="color: green;" onclick="document.getElementById('trailerModal').classList.remove('hidden')"><i class="bi bi-camera-reels"></i>VOIR BD</button>
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="{{asset('images/blanche.jpg')}}">
                <div class="content">

                    <div class="title">BLANCHE NEIGE</div>

                    <div class="buttons">
                        <button>RESERVER</button>
                        <button style="color: orangered;" onclick="document.getElementById('trailerModal').classList.remove('hidden')"><i class="bi bi-camera-reels"></i>VOIR BD</button>
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="{{asset('images/amateur.jpg')}}">
                <div class="content">

                    <div class="title">THE AMATEUR</div>

                    <div class="buttons">
                        <button>RESERVER</button>
                        <button style="color: black;" onclick="document.getElementById('trailerModal').classList.remove('hidden')"><i class="bi bi-camera-reels"></i>VOIR BD</button>
                    </div>
                </div>
            </div>
        </div>



        <!-- list thumnail -->
        <div class="thumbnail">
            <div class="item">
                <img src="{{asset('images/v.jpg')}}">
                <div class="content">
                    <div class="title">
                        Venom
                    </div>
                    <div class="description">
                        Let there be carnage
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="{{asset('images/ab.webp')}}">
                <div class="content">
                    <div class="title">
                        Le gendarme de
                    </div>
                    <div class="description">
                        abobo
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="{{asset('images/blanche.jpg')}}">
                <div class="content">
                    <div class="title">
                        Blanche Neige
                    </div>
                    <div class="description">
                        Créateur belle et la bête
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="{{asset('images/amateur.jpg')}}">
                <div class="content">
                    <div class="title">
                        The Amateur
                    </div>
                    <div class="description">
                        Ne le sous-estime pas
                    </div>
                </div>
            </div>
        </div>
        <!-- next prev -->

        <div class="arrows">
            <button id="prev"><</button>
            <button id="next">></button>
        </div>
        <!-- time running -->
        <div class="time"></div>
    </div>

    <!-- Modal Trailer -->
    <div id="trailerModal" class="fixed inset-0 bg-black bg-opacity-80 z-50 flex justify-center items-center hidden">
        <div class="relative w-full max-w-4xl">
            <iframe class="w-full h-96 rounded-lg" src="https://www.youtube.com/embed/u9Mv98Gr5pY" title="Venom Trailer"
                frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
            <button onclick="document.getElementById('trailerModal').classList.add('hidden')"
                class="absolute top-2 right-2 text-white text-xl">&times;</button>
        </div>
    </div>


    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl font-bold mb-6 text-indigo-600">Tous les films disponibles</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($films as $film)
                <div class="relative group bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    <img src="{{ $film->affiche }}" alt="{{ $film->titre }}" class="w-full h-64 object-cover">

                    <!-- Overlay au hover -->
                    <div class="absolute inset-0 bg-black bg-opacity-60 text-white opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-center items-center text-center p-4">
                        <p class="text-sm mb-1"><strong>Durée :</strong> {{ $film->duree ?? 'Indisponible' }}</p>
                        <p class="text-sm"><strong>Catégorie :</strong> {{ $film->categorie->nom_categorie ?? 'Non classé' }}</p>
                    </div>

                    
                </div>
            @empty
                <p class="text-gray-500">Aucun film enregistré pour l’instant.</p>
            @endforelse
        </div>
    </div>

@endsection
