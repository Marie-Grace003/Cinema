@extends ('public.layout')

@section('content')
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animate-fadeIn {
            animation: fadeIn 1s ease-in forwards;
        }
    </style>


    <header class="container mx-auto px-4 py-8 mt-6">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-4 md:mb-0 uppercase">Les tarifs pour nos salles</h1>
        </div>

        <div class="h-1 bg-blue-500 dark:bg-blue-600 w-32 mb-8"></div>

    </header>

    <div class="flex justify-center p-4">
        <img src="{{ asset('images/tarifs.png') }}" alt="Affiche des tarifs"
            class="w-full max-w-md md:max-w-lg lg:max-w-xl object-cover rounded-lg shadow-lg opacity-0 animate-fadeIn">
    </div>

    <header class="container mx-auto px-4 py-8 mt-6">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-4 md:mb-0 uppercase">tarifs pour la pause gourmande</h1>
        </div>

        <div class="h-1 bg-blue-500 dark:bg-blue-600 w-32 mb-8"></div>

    </header>

    <div class="flex justify-center p-4">
        <div class="overflow-hidden rounded-lg shadow-lg w-full max-w-md md:max-w-lg lg:max-w-xl">
            <img src="{{ asset('images/amusements.png') }}" alt="Affiche des tarifs"
                class="w-full object-cover transform transition-transform duration-500 hover:scale-110 opacity-0 animate-fadeIn">
        </div>
    </div>

@endsection
