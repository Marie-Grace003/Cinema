{{-- resources/views/categories/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Catégories') }}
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
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('categories.create') }}" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-600">
                    + Ajouter une catégorie
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-700 text-left">
                            <th class="px-6 py-3 text-sm font-medium text-gray-700 dark:text-gray-200">Nom</th>
                            <th class="px-6 py-3 text-sm font-medium text-gray-700 dark:text-gray-200">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $categorie)
                            <tr class="border-b border-gray-200 dark:border-gray-600">
                                <td class="px-6 py-4 text-gray-900 dark:text-gray-100">{{ $categorie->nom_categorie }}</td>
                                <td class="px-6 py-4 flex space-x-4">
                                    <a href="{{ route('categories.edit', $categorie) }}" class="text-indigo-500 hover:underline"><i class="bi bi-pencil-fill">Modifier</i></a>

                                    <form action="{{ route('categories.destroy', $categorie) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline"><i class="bi bi-trash-fill">Supprimer</i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                        Aucune catégorie enregistrée.
                                    </td>
                                </tr>
                            
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
