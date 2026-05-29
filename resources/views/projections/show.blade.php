<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ $projection->film->titre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex flex-col md:flex-row h-full md:h-[500px]">
                    <!-- Affiche -->
                    @if ($projection->film->affiche)
                        <div class="md:w-1/3 h-full">
                            <img src="{{ $projection->film->affiche }}" alt="Affiche du film"
                                 class="w-full h-full object-cover rounded-t-md md:rounded-l-md md:rounded-tr-none">
                        </div>
                    @endif

                    <!-- Infos -->
                    <div class="p-6 md:w-2/3">
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2">
                            {{ $projection->film->titre }}
                        </h3>

                        <p class="text-sm font-bold  text-gray-600 dark:text-gray-400 mb-2">
                            Catégorie : {{ $projection->film->categorie->nom_categorie ?? 'Non spécifiée' }}
                        </p>

                        <p class="text-sm font-bold  text-gray-600 dark:text-gray-400 mb-2">
                            Durée : {{ $projection->film->duree }}
                        </p>

                        <p class="text-sm font-bold  text-gray-600 dark:text-gray-400 mb-2">
                            Acteurs : {{ $projection->film->acteurs }}
                        </p>

                        <p class="tex font-bold t-sm text-gray-600 dark:text-gray-400 mb-2">
                            Salle : {{ $projection->salle->nom }}
                        </p>

                        <p class="te font-bold xt-sm text-gray-600 dark:text-gray-400 mb-2">
                            Date : {{ \Carbon\Carbon::parse($projection->date_projection)->format('d/m/Y') }}
                        </p>

                        <p class="tex font-bold t-sm text-gray-600 dark:text-gray-400 mb-2">
                            Heure : {{ $projection->heure_projection }}
                        </p>

                        <p class="text-gray font-bold -700 dark:text-gray-200 leading-relaxed mt-4">
                            Description : {{ $projection->film->description }}
                        </p>
                    </div>
                </div>

            </div>

            <div class="mt-6 flex justify-end">
                <a href="{{ route('projections.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded">
                    Retour à la liste
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
