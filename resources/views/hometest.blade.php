<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
    <!-- Alpine.js (à mettre dans ton <head> si ce n’est pas déjà fait) -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Carousel avec modal -->
<div x-data="{ open: false, videoUrl: '' }" class="relative w-full max-w-6xl mx-auto mt-10">

    <!-- Carousel -->
    <div class="flex overflow-x-auto snap-x snap-mandatory gap-6 pb-4">
        <!-- Film 1 -->
        <div class="snap-start shrink-0 w-64 bg-cinema-bleufonce text-white rounded-lg overflow-hidden shadow-lg">
            <img src="https://image.tmdb.org/t/p/w500/8UlWHLMpgZm9bx6QYh0NFoq67TZ.jpg" alt="Film 1">
            <div class="p-4">
                <h3 class="text-xl font-bold">Wonder Woman 1984</h3>
                <button
                    @click="videoUrl = 'https://www.youtube.com/embed/sfM7_JLk-84?autoplay=1'; open = true"
                    class="mt-2 bg-cinema-accent px-4 py-2 rounded hover:bg-cinema-bleufonce transition">
                    Voir la bande-annonce
                </button>
            </div>
        </div>

        <!-- Film 2 -->
        <div class="snap-start shrink-0 w-64 bg-cinema-bleufonce text-white rounded-lg overflow-hidden shadow-lg">
            <img src="https://image.tmdb.org/t/p/w500/qAZ0pzat24kLdO3o8ejmbLxyOac.jpg" alt="Film 2">
            <div class="p-4">
                <h3 class="text-xl font-bold">Black Widow</h3>
                <button
                    @click="videoUrl = 'https://www.youtube.com/embed/Fp9pNPdNwjI?autoplay=1'; open = true"
                    class="mt-2 bg-cinema-accent px-4 py-2 rounded hover:bg-cinema-bleufonce transition">
                    Voir la bande-annonce
                </button>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div
        x-show="open"
        style="background-color: rgba(0, 0, 0, 0.8)"
        class="fixed inset-0 z-50 flex items-center justify-center"
        x-transition
    >
        <div class="bg-black w-full max-w-3xl aspect-video relative">
            <template x-if="videoUrl">
                <iframe
                    :src="videoUrl"
                    class="w-full h-full"
                    frameborder="0"
                    allow="autoplay; encrypted-media; fullscreen"
                    allowfullscreen
                ></iframe>
            </template>
            <button @click="open = false; videoUrl = ''"
                class="absolute top-2 right-2 text-white text-xl font-bold bg-cinema-accent px-3 py-1 rounded hover:bg-cinema-bleufonce">
                ✕
            </button>
        </div>
    </div>
</div>




</body>
</html>
