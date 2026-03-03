@extends('layouts.public')

@section('content')
{{-- 🎥 Section Hero avec vidéo --}}
<section>
<section class=" dark:text-[#f5f5f5]  relative h-[600px] w-full overflow-hidden mt-3">
    <div class="absolute inset-0 -z-10 pointer-events-none">
        <div class="w-full h-full">
            <iframe
                class="w-full h-full"
                src="https://www.youtube.com/embed/Op13gJi_yV8?autoplay=1&mute=1&controls=0&loop=1&playlist=Op13gJi_yV8&showinfo=0&modestbranding=1&rel=0"
                title="YouTube video player"
                frameborder="0"
                allow="autoplay; encrypted-media; fullscreen"
                allowfullscreen
            ></iframe>
        </div>
    </div>

    <div class="absolute inset-0 bg-black/60 -z-0"></div>

    <div class="relative z-10 flex flex-col items-start justify-center h-full px-6 max-w-5xl mx-auto text-white">
        <p class="text-sm text-gray-300 mb-2">2025</p>
        <h1 class="text-4xl md:text-5xl font-bold mb-4">LE MELANGE DES GENRES</h1>

        <div class="flex space-x-4 text-sm text-gray-300 mb-6">
            <span>Action</span>
            <span>•</span>
            <span>Drame</span>
        </div>

        <div class="flex items-center space-x-6 mb-6">
            <div class="flex items-center space-x-1 text-sm">
                <span class="text-yellow-400 font-semibold">IMDb</span>
                <span>8.1/10</span>
            </div>
            <div class="flex items-center space-x-1 text-sm">
                <span class="text-yellow-400 font-semibold">Rotten</span>
                <span>9.3/10</span>
            </div>
        </div>

        <div class="flex space-x-4">
            <a href="#" class="bg-yellow-400 text-black px-5 py-2 rounded-full font-semibold text-sm hover:bg-yellow-300 transition">
                ▶ Voir la bande-annonce
            </a>
            <a href="#" class="text-white underline text-sm">En savoir plus</a>
        </div>
    </div>
</section>


{{-- 🎞️ Section Films --}}
<section class="bg-white dark:bg-black py-12 transition-colors duration-300" id="filmer">
    <div class="max-w-6xl mx-auto py-8">
        <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-white mb-6">🎬 Films à l’affiche</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 justify-center">
            @foreach ($films as $film)
                <div class="bg-gray-900 text-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transform hover:scale-105 transition duration-300 w-full max-w-xs mx-auto">
                    <div class="relative">
                        <img src="{{ asset('storage/' . $film->image) }}" alt="{{ $film->titre }}"
                             class="w-full h-48 object-cover">

                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-transparent to-transparent p-4">
                            <h3 class="text-lg font-bold truncate">{{ $film->titre }}</h3>
                        </div>
                    </div>

                    <div class="p-4">
                        {{-- Tags --}}
                        <div class="flex flex-wrap gap-1 mb-2">
                            @foreach($film->tags as $tag)
                                <span class="text-xs bg-white text-gray-800 px-2 py-0.5 rounded-full">
                                    #{{ $tag->nom }}
                                </span>
                            @endforeach
                        </div>

                        {{-- Mini-synopsis --}}
                        <p class="text-sm text-gray-300 mb-3 line-clamp-2">
                            {{ Str::limit($film->synopsis, 90) }}
                        </p>

                        {{-- Bouton + Étoiles --}}
                        <div class="flex items-center justify-between">
                            <a href="{{ route('films.show', $film->id) }}"
                               class="text-sm bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded-full">
                                Voir plus
                            </a>

                            <div class="flex gap-0.5 text-yellow-400">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.561-.955L10 0l2.95 5.955 6.561.955-4.756 4.635 1.123 6.545z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</section>
{{-- 🤝 Section Partenaires / Logos défilants --}}
<section class="bg-white dark:bg-black py-12">
    <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-white mb-8">Nos partenaires</h2>

    <div class="overflow-hidden">
        <div class="flex animate-scroll space-x-12 px-4">
            @for ($i = 0; $i < 2; $i++)
                <img src="{{ asset('images/R.png') }}" class="h-16 object-contain" alt="Logo 1">
                <img src="{{ asset('images/img2.jpg') }}" class="h-16 object-contain" alt="Logo 2">
                <img src="{{ asset('images/logo3.webp') }}" class="h-16 object-contain" alt="Logo 3">
                <img src="{{ asset('images/logo4.jpg') }}" class="h-16 object-contain" alt="Logo 4">
                <img src="{{ asset('images/OIP.jpg') }}" class="h-16 object-contain" alt="Logo 5">
                <img src="{{ asset('images/logo6.jpg') }}" class="h-16 object-contain" alt="Logo 6">
            @endfor
        </div>
    </div>
</section>
</section>

@endsection
