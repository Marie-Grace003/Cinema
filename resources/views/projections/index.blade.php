<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Liste des projections') }}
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
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('projections.create') }}" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-600">
                    + Ajouter une projection
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-md sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-100 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-200">Film</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-200">Salle</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-200">Date</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-200">Heure</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-200">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800">
                        @forelse ($projections as $projection)
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $projection->film->titre }}</td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $projection->salle->nom }}</td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $projection->date_projection }}</td>
                                <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $projection->heure_projection }}</td>
                                <td class="px-6 py-4 space-x-4">
                                    <a href="{{ route('projections.show', $projection) }}" class="text-yellow-500 hover:underline"><i class="bi bi-eye-fill">Voir</i></a>
                                    <a href="{{ route('projections.edit', $projection) }}" class="text-indigo-500 hover:underline"><i class="bi bi-pencil-fill">Modifier</i></a>
                                    <form action="{{ route('projections.destroy', $projection) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Supprimer cette projection ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline"><i class="bi bi-trash-fill">Supprimer</i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-300">
                                    Aucune projection enregistrée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
