{{-- resources/views/films_avenir/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Liste des films à venir') }}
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
                <a href="{{ route('films-avenir.create') }}"
                    class="bg-blue-700 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded">
                    + Ajouter un film à venir
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-700 text-left">
                            <th class="px-6 py-3 text-sm font-medium text-gray-700 dark:text-gray-200">Titre</th>
                            <th class="px-6 py-3 text-sm font-medium text-gray-700 dark:text-gray-200">Date sortie</th>
                            <th class="px-6 py-3 text-sm font-medium text-gray-700 dark:text-gray-200">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($filmsAvenir as $films_avenir)
                            <tr class="border-b border-gray-200 dark:border-gray-600">
                                <td class="px-6 py-4 text-gray-900 dark:text-gray-100">{{ $films_avenir->titre }}</td>
                                <td class="px-6 py-4 text-gray-900 dark:text-gray-100">{{ $films_avenir->date_sortie }}</td>
                                <td class="px-6 py-4 flex space-x-4">
                                    <a href="{{ route('films-avenir.edit', $films_avenir) }}" class="text-indigo-500 hover:underline"><i class="bi bi-pencil-fill">Modifier</i></a>

                                    <form action="{{ route('films-avenir.destroy', $films_avenir) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline"><i class="bi bi-trash-fill">Supprimer</i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                        Aucun film à venir enregistré.
                                    </td>
                                </tr>

                        @endforelse
                    </tbody>
                </table>
            </div>


        </div>
    </div>
</x-app-layout>

