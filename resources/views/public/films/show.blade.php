@extends('public.layout')

@section('content')

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="grid md:grid-cols-2 gap-8 items-start">
            <!-- Affiche -->
            <div x-data="{ open: false, videoUrl: '' }">
                <div class="relative">
                    <img src="{{ $film->affiche }}" alt="{{ $film->titre }}"
                        class="rounded-lg shadow-md w-96 h-96 object-cover">

                    <a href="{{$film->bande_annonce}}" class="absolute inset-0 flex items-center justify-center" data-bs-toggle="modal"
                        data-bs-target="#trailerModal"
                        @click.prevent="videoUrl = '{{ $film->bande_annonce }}&autoplay=1'; open = true">
                        <span>
                            <i
                                class="bi bi-play-circle-fill text-white text-5xl opacity-80 hover:opacity-100 transition-opacity"></i>
                        </span>
                    </a>

                </div>

                <!-- Modal pour la bande-annonce -->
                <div x-show="open" x-transition
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75"
                    @click.self="open = false; videoUrl = ''">
                    <div class="bg-gray-900 rounded-lg overflow-hidden w-4/5 max-w-4xl">
                        <div class="flex justify-between items-center p-4 border-b border-gray-700">
                            <h3 class="text-white text-xl">Bande-annonce : {{ $film->titre }}</h3>
                            <button @click="open = false; videoUrl = ''" class="text-gray-300 hover:text-white">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <div class="relative" style="padding-bottom: 56.25%;">
                            <iframe x-bind:src="videoUrl" class="absolute top-0 left-0 w-full h-full" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const trailerModal = document.getElementById('trailerModal');
                    const trailerFrame = document.getElementById('trailerFrame');

                    // Charger la vidéo uniquement quand le modal s'ouvre
                    trailerModal.addEventListener('show.bs.modal', function() {
                        const videoSrc = trailerFrame.getAttribute('data-src');
                        trailerFrame.setAttribute('src', videoSrc);
                    });

                    // Arrêter la vidéo quand le modal se ferme
                    trailerModal.addEventListener('hidden.bs.modal', function() {
                        trailerFrame.setAttribute('src', 'about:blank');
                    });
                });
            </script>

            <!-- Infos film -->
            <div>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-4 uppercase"
                    style="font-family: 'Montserrat'">{{ $film->titre }}</h1>

                <p class="text-sm dark:text-cinema-grisclair text-gray-800 mb-2"><strong>Durée :</strong>
                    {{ $film->duree }}</p>
                <p class="text-sm dark:text-cinema-grisclair text-gray-800 mb-2"><strong>Catégorie :</strong>
                    {{ $film->categorie->nom_categorie ?? 'Non catégorisé' }}</p>
                <p class="text-sm dark:text-cinema-grisclair text-gray-800 mb-2"><strong>Acteurs :</strong>
                    {{ $film->acteurs }}</p>
                <p class="text-sm dark:text-cinema-grisclair text-gray-800 mt-4"><strong>Description :</strong></p>
                <p class="dark:text-slate-300 text-gray-700 mt-1">{{ $film->description }}</p>
            </div>
        </div>

        <!-- Projections -->
        <div class="mt-12">
            <h2
                class="text-2xl font-semibold dark:text-white text-cinema-bleufonce underline underline-offset-4 decoration-2 dark:decoration-cinema-glacier decoration-blue-800 mb-4">
                Projections disponibles</h2>

            @if ($film->projections->count())
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($film->projections as $projection)
                        <div
                            class="dark:bg-slate-150 bg-blue-100 text-slate-900 dark:text-gray-950 rounded-lg shadow-md p-4">
                            <p><strong><i class="bi bi-calendar-event-fill"></i> Date :</strong>
                                {{ \Carbon\Carbon::parse($projection->date_projection)->format('d/m/Y') }}</p>
                            <p><strong><i class="bi bi-hourglass-split"></i> Heure :</strong>
                                {{ \Carbon\Carbon::parse($projection->heure_projection)->format('H:i') }}</p>
                            <p><strong><i class="bi bi-house-check-fill"></i> Salle :</strong>
                                {{ $projection->salle->nom }}</p>

                            <a href="{{ route('reservations.create', ['projection' => $projection->id]) }}"
                                class="inline-block mt-4 dark:bg-blue-800 bg-blue-700 dark:text-white text-white px-4 py-2 rounded hover:bg-blue-900 transition">
                                <i class="bi bi-ticket-detailed-fill"></i> Réserver
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">Aucune projection prévue pour le moment.</p>
            @endif
        </div>
    </div>
@endsection
