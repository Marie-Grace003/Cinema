<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Ajouter une projection') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <form method="POST" action="{{ route('projections.store') }}">
                    @csrf

                    <!-- Film -->
                    <div class="mb-4">
                        <label for="film_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Film</label>
                        <select name="film_id" id="film_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" required>
                            <option value="">-- Choisir un film --</option>
                            @foreach ($films as $film)
                                <option value="{{ $film->id }}" {{ old('film_id') == $film->id ? 'selected' : '' }}>
                                    {{ $film->titre }}
                                </option>
                            @endforeach
                        </select>
                        @error('film_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Salle -->
                    <div class="mb-4">
                        <label for="salle_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Salle</label>
                        <select name="salle_id" id="salle_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white" required>
                            <option value="">-- Choisir une salle --</option>
                            @foreach ($salles as $salle)
                                <option value="{{ $salle->id }}" {{ old('salle_id') == $salle->id ? 'selected' : '' }}>
                                    {{ $salle->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('salle_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date -->
                    <div class="mb-4">
                        <label for="date_projection" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date</label>
                        <input type="date" name="date_projection" id="date_projection" value="{{ old('date_projection') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white">
                        @error('date_projection')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Heure -->
                    <div class="mb-4">
                        <label for="heure_projection" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Heure</label>
                        <input type="time" name="heure_projection" id="heure_projection" value="{{ old('heure_projection') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:bg-gray-900 dark:text-white">
                        @error('heure_projection')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bouton -->
                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-700 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
