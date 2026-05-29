@extends('layouts.app')

@section('content')
<div class="py-10">
    <h1 class="text-3xl font-bold text-center mb-10">Projections dans la salle {{ $salle->nom }}</h1>

    <div class="flex flex-col gap-6 mx-4 md:mx-20">

        @forelse ($projections as $projection)
            <div class="flex flex-col md:flex-row bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
                <img src="{{ $projection->film->affiche }}" alt="{{ $projection->film->titre }}" class="w-full md:w-1/3 h-64 object-cover">

                <div class="p-6 flex flex-col justify-between w-full">
                    <div>
                        <h2 class="text-2xl font-semibold mb-2">{{ $projection->film->titre }}</h2>
                        <p class="text-gray-600 dark:text-gray-300">Date : {{ \Carbon\Carbon::parse($projection->date_projection)->format('d/m/Y') }}</p>
                        <p class="text-gray-600 dark:text-gray-300">Heure : {{ \Carbon\Carbon::parse($projection->heure_projection)->format('H:i') }}</p>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('films.show', $projection->film_id) }}"
                           class="inline-block bg-blue-700 dark:bg-blue-800 text-white py-2 px-4 rounded hover:bg-blue-900 transition">
                            Infos & Réservations
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500 dark:text-gray-400">Aucune projection prévue pour cette salle.</p>
        @endforelse

    </div>
</div>
@endsection
