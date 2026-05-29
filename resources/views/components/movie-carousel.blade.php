<!-- resources/views/components/movie-carousel.blade.php -->
@props(['movies'])

<div x-data="movieCarousel()" class="relative w-[320px] mx-auto mt-[100px] perspective-[1000px]">
    <div class="carousel absolute w-full h-full transform-style-preserve-3d animate-rotate360">
        @foreach ($movies as $index => $movie)
            <div class="carousel__face absolute w-[300px] h-[187px] top-[20px] left-[10px] right-[10px] bg-cover flex shadow-inner-dark"
                 style="background-image: url('{{ $movie['poster_url'] }}'); transform: rotateY({{ $index * 40 }}deg) translateZ(430px);">
            </div>
        @endforeach
    </div>
</div>

@once
    @push('styles')
        <style>
            .perspective-[1000px] {
                perspective: 1000px;
            }

            .transform-style-preserve-3d {
                transform-style: preserve-3d;
            }

            .shadow-inner-dark {
                box-shadow: inset 0 0 0 2000px rgba(0,0,0,0.5);
            }

            @keyframes rotate360 {
                from {
                    transform: rotateY(0deg);
                }
                to {
                    transform: rotateY(-360deg);
                }
            }

            .animate-rotate360 {
                animation: rotate360 60s infinite forwards linear;
            }
        </style>
    @endpush
@endonce
