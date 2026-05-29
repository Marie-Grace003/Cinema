<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Ajouter un film à venir') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <form action="{{ route('films-avenir.store') }}" method="POST">
                    @csrf

                    <!-- Titre film -->
                    <div class="mb-4">
                        <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Titre du film</label>
                        <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" />
                        @error('titre')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="date_sortie" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Date de sortie du film
                        </label>
                        <div class="flex space-x-2">
                            <select name="mois" id="mois" required
                                class="mt-1 block w-1/2 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white">
                                <option value="">-- Mois --</option>
                                @foreach ([
                                    'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
                                    'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
                                ] as $mois)
                                    <option value="{{ $mois }}" {{ old('mois') == $mois ? 'selected' : '' }}>
                                        {{ $mois }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="annee" id="annee" required
                                class="mt-1 block w-1/2 rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white">
                                <option value="">-- Année --</option>
                                @for ($i = date('Y'); $i <= date('Y') + 5; $i++)
                                    <option value="{{ $i }}" {{ old('annee') == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        {{-- ⚠️ Ici on corrige l'erreur affichée : --}}
                        @error('mois')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        @error('annee')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>



                    <div class="mb-4">
                        <label for="affiche" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Affiche du film</label>
                        <input type="text" name="affiche" id="affiche" value="{{ old('affiche') }}" required
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" />
                        @error('affiche')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bouton -->
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-700 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded">
                            Ajouter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
