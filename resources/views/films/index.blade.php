{{-- resources/views/films/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Liste des films') }}
        </h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success bg-green-200 text-green-800 p-4 rounded">
            {{ session('success') }}
        </div>

        <script>
            setTimeout(function() {
                document.getElementById('success-alert').classList.add('opacity-0');
                setTimeout(function() {
                    document.getElementById('success-alert').style.display = 'none';
                }, 500); // Délai avant de cacher l'élément
            }, 3000); // Délai avant de commencer la disparition (en millisecondes)
        </script>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('films.create') }}"
                    class="bg-blue-700 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded">
                    + Ajouter un film
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($films as $film)
                    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
                        @if ($film->affiche)
                            <img src="{{ $film->affiche }}" alt="Affiche de {{ $film->titre }}"
                                class="w-full h-64 object-cover">
                        @endif

                        <div class="p-4">
                            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100">{{ $film->titre }}</h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm mb-2">
                                {{ Str::limit($film->description, 100) }}</p>

                            <p class="text-gray-600 dark:text-gray-300 text-sm mb-2">{{ Str::limit($film->duree, 100) }}
                            </p>

                            <p class="text-gray-600 dark:text-gray-300 text-sm mb-2">
                                {{ Str::limit($film->acteurs, 100) }}</p>

                            @if ($film->categorie)
                                <span
                                    class="inline-block bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-xs px-2 py-1 rounded">
                                    {{ $film->categorie->nom }}
                                </span>
                            @endif

                            <div class="mt-4 flex justify-between">
                                <a href="{{ route('films.show', $film) }}" class="text-yellow-500 hover:underline"><i
                                        class="bi bi-eye-fill">Voir</i></a>
                                <a href="{{ route('films.edit', $film) }}" class="text-indigo-600 hover:underline"><i
                                        class="bi bi-pencil-fill">Modifier</i></a>

                                <form action="{{ route('films.destroy', $film) }}" method="POST"
                                    onsubmit="return confirm('Supprimer ce film ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline"><i
                                            class="bi bi-trash-fill">Supprimer</i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($films->isEmpty())
                <p class="text-center text-gray-500 dark:text-gray-400 mt-6">Aucun film trouvé.</p>
            @endif
        </div>
    </div>
</x-app-layout>
