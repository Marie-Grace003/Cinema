<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Modifier un film') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <form method="POST" action="{{ route('films.update', $film) }}">
                    @csrf
                    @method('PUT')

                    <!-- Titre -->
                    <div class="mb-4">
                        <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Titre</label>
                        <input type="text" name="titre" id="titre" value="{{ old('titre', $film->titre) }}" required
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" />
                        @error('titre')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                        <textarea name="description" id="description" rows="4"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white">{{ old('description', $film->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Affiche -->
                    <div class="mb-4">
                        <label for="affiche" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Lien de l'affiche (URL)</label>
                        <input type="text" name="affiche" id="affiche" value="{{ old('affiche', $film->affiche) }}"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" />
                        @error('affiche')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Durée -->
                    <div class="mb-4">
                        <label for="duree" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Durée du film</label>
                        <input type="text" name="duree" id="duree" value="{{ old('duree', $film->duree) }}" required
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" />
                        @error('duree')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Acteurs -->
                    <div class="mb-4">
                        <label for="acteurs" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Acteurs</label>
                        <input type="text" name="acteurs" id="acteurs" value="{{ old('acteurs', $film->acteurs) }}" required
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" />
                        @error('acteurs')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Catégorie -->
                    <div class="mb-4">
                        <label for="categorie_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Catégorie</label>
                        <select name="categorie_id" id="categorie_id"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white">
                            <option value="">-- Choisir une catégorie --</option>
                            @foreach ($categories as $categorie)
                                <option value="{{ $categorie->id }}" {{ old('categorie_id', $film->categorie_id) == $categorie->id ? 'selected' : '' }}>
                                    {{ $categorie->nom_categorie }}
                                </option>
                            @endforeach
                        </select>
                        @error('categorie_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                     <!-- Bande-annonce -->
                     <div class="mb-4">
                        <label for="bande_annonce" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Lien de la bande-annonce (YouTube)</label>
                        <input type="text" name="bande_annonce" id="bande_annonce" value="{{ old('bande_annonce', $film->bande_annonce ?? '') }}"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white">
                        @error('bande_annonce')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bouton -->
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-indigo-500 hover:bg-indigo-600 text-white font-semibold px-6 py-2 rounded">
                            Modifier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
