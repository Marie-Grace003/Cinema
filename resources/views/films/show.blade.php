<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $film->titre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex flex-col md:flex-row h-full md:h-[500px]">
                    <!-- Affiche -->
                    @if ($film->affiche)
                        <div class="md:w-1/3 h-full">
                            <img src="{{ $film->affiche }}" alt="Affiche de {{ $film->titre }}"
                                class="w-full h-full object-cover rounded-t-md md:rounded-l-md md:rounded-tr-none">
                        </div>
                    @endif

                    <!-- Infos -->
                    <div class="p-6 md:w-2/3">
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2">
                            {{ $film->titre }}
                        </h3>

                        @if ($film->categorie)
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                Catégorie :
                                <span class="bg-indigo-100 dark:bg-indigo-700 text-indigo-800 dark:text-indigo-100 px-2 py-1 rounded">
                                    {{ $film->categorie->nom_categorie }}
                                </span>
                            </p>
                        @endif

                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            Durée :
                            <span class="text-gray-800 dark:text-white px-2 py-1">
                                {{ $film->duree }}
                            </span>
                        </p>

                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            Acteurs :
                            <span class="text-gray-800 dark:text-white px-2 py-1">
                                {{ $film->acteurs }}
                            </span>
                        </p>

                        <p class="text-gray-700 dark:text-gray-200 leading-relaxed">
                            {{ $film->description }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <a href="{{ route('films.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded">
                    Retour à la liste
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
