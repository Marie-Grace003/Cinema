<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Modifier le film à venir') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <form action="{{ route('films-avenir.update', $filmAvenir) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nom film à venir -->
                    <div class="mb-4">
                        <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Titre du
                            film</label>
                        <input type="text" name="titre" id="titre"
                            value="{{ old('titre', $filmAvenir->titre) }}" required
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" />
                        @error('titre')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mois -->
                    <div class="mb-4">
                        <label for="mois" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mois de
                            sortie</label>
                        <select name="mois" id="mois" required
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white">
                            @foreach (['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'] as $mois)
                                <option value="{{ $mois }}"
                                    {{ old('mois', explode(' ', $filmAvenir->date_sortie)[0]) == $mois ? 'selected' : '' }}>
                                    {{ $mois }}
                                </option>
                            @endforeach
                        </select>
                        @error('mois')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Année -->
                    <div class="mb-4">
                        <label for="annee" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Année
                            de sortie</label>
                        <input type="number" name="annee" id="annee"
                            value="{{ old('annee', explode(' ', $filmAvenir->date_sortie)[1]) }}" required
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" />
                        @error('annee')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <div class="mb-4">
                        <label for="affiche" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Affiche
                            du film</label>
                        <input type="text" name="affiche" id="affiche"
                            value="{{ old('affiche', $filmAvenir->affiche) }}" required
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" />
                        @error('affiche')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bouton -->
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded">
                            Modifier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
