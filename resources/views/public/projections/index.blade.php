@extends('public.layout')

@section('content')

<header class="container mx-auto px-4 py-8 mt-20">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white md:mb-0 uppercase">
            Toutes les projections disponibles <i class="bi bi-camera-reels-fill"></i>
        </h1>
    </div>

    <div class="h-1 bg-blue-500 dark:bg-blue-600 w-32 mb-8"></div>

</header>

<div class="container mx-auto p-6">


    <!-- Sélecteur de dates -->
    <div class="flex space-x-2 overflow-x-auto p-4">
        @php
            // Récupérer la date sélectionnée depuis l'URL ou utiliser la date d'aujourd'hui par défaut
            $selectedDate = request()->query('date') ?
                \Carbon\Carbon::parse(request()->query('date')) :
                \Carbon\Carbon::today();

            // Définir la locale en français
            \Carbon\Carbon::setLocale('fr');
        @endphp

        @for ($i = 0; $i < 7; $i++)
            @php
                $date = \Carbon\Carbon::today()->addDays($i);
                $isSelected = $date->format('Y-m-d') === $selectedDate->format('Y-m-d');
                $buttonClass = $isSelected
                    ? 'px-4 py-2 rounded-full bg-cinema-accent text-white font-bold hover:bg-cinema-glacier transition'
                    : 'px-4 py-2 rounded-full bg-gray-200 hover:bg-gray-400 transition';
            @endphp

            <a href="{{ route('public.projections.index') }}?date={{ $date->format('Y-m-d') }}"
               class="{{ $buttonClass }}"
               role="button"
               aria-pressed="{{ $isSelected ? 'true' : 'false' }}">
                {{ ucfirst($date->isoFormat('ddd DD MMM')) }}
                @if($date->isToday())
                    <span class="ml-1 text-xs">(Aujourd'hui)</span>
                @endif
            </a>
        @endfor
    </div>



    <!-- Titre des projections filtrées -->
    <div class="mt-8 px-4 mb-4">
        <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-300">
            @if(request()->has('date'))
                Projections du {{ $selectedDate->isoFormat('DD MMMM YYYY') }}
            @else
                Toutes les projections à venir
            @endif
        </h2>
    </div>

    <!-- Liste des projections -->
    <div class="grid md:grid-cols-2 gap-6">
        @forelse ($projections as $projection)
            <div class="flex bg-white rounded-lg shadow-lg overflow-hidden dark:bg-gray-800">

                <!-- Affiche du film -->
                <div class="w-1/3">
                    <a href="">
                    <img src="{{ $projection->film->affiche }}" alt="Affiche du film" class="h-full w-full object-cover">
                    </a>
                </div>

                <!-- Infos du film -->
                <div class="w-2/3 p-4 flex flex-col justify-between dark:text-white">
                    <div>
                        <h2 class="text-xl font-extrabold italic mb-2 uppercase dark:text-white">{{ $projection->film->titre }}</h2>


                        <p><strong><i class="bi bi-alarm-fill"></i> Durée :</strong>
                            {{  $projection->film->duree }}</p>

                        <p><strong><i class="bi bi-bookmark-heart"></i> Catégorie :</strong>
                            {{  $projection->film->categorie->nom_categorie }}</p>

                        <p><strong><i class="bi bi-hourglass-split"></i> Heure :</strong>
                            {{ \Carbon\Carbon::parse($projection->heure_projection)->format('H:i') }}</p>
                        <p><strong><i class="bi bi-house-check-fill"></i> Salle :</strong>
                            {{ $projection->salle->nom }}</p>
                    </div>

                    <!-- Mini-card bouton Réserver -->
                    <div class="mt-4">
                        <a href="{{ route('reservations.create', $projection->id) }}" class="inline-block mt-4 dark:bg-blue-800 bg-blue-700 dark:text-white text-white px-4 py-2 rounded hover:bg-blue-900 transition">
                            <i class="bi bi-ticket-detailed-fill"></i> Réserver
                        </a>

                        {{-- <a href="{{ route('showFilm') }}"
                            class="bg-blue-900 text-white py-2 px-4 rounded mt-4 text-center font-bold">
                            Infos
                        </a> --}}
                    </div>
                </div>

            </div>
        @empty
        <div class="text-center mt-4">
            <p class="col-span-2 text-2xl md:text-3xl font-bold text-gray-900 dark:text-white md:mb-0">
                Aucune projection trouvée pour cette date <i class="bi bi-camera-video-off-fill"></i>
            </p>
        </div>
        @endforelse
    </div>

</div>
@endsection
